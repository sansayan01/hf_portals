<?php

namespace App\Services;

use App\Models\MailAccount;
use App\Models\MailSetting;
use Illuminate\Support\Facades\Http;

class HostingerMailSyncService
{
    protected string $baseUrl = 'https://developers.hostinger.com/api/mail/v1';

    /**
     * Fetch mail orders, mailboxes and aliases from Hostinger and store
     * them in mail_accounts for display in the dashboard.
     *
     * @return array{synced: int, aliases: int, domain: string|null}
     */
    public function sync(): array
    {
        $token = config('services.hostinger.token');
        if (empty($token)) {
            throw new \RuntimeException('Hostinger API token is not set on the server (.env me HOSTINGER_API_TOKEN lagana hoga).');
        }

        $orders = $this->fetchAll($token, '/orders');
        $order = collect($orders)->first(function ($o) {
            return ($o['domain']['name'] ?? null) === 'hforg.in';
        }) ?? ($orders[0] ?? null);

        if (!$order || empty($order['id'])) {
            throw new \RuntimeException('Hostinger par hforg.in ka mail order nahi mila.');
        }

        $orderId = $order['id'];
        $mailboxes = $this->fetchAll($token, "/orders/{$orderId}/mailboxes");
        $aliases = $this->fetchAll($token, "/orders/{$orderId}/aliases");

        // Count aliases per mailbox from the aliases list itself.
        $aliasCounts = [];
        foreach ($aliases as $alias) {
            $mailboxId = $alias['mailbox']['id'] ?? null;
            if ($mailboxId) {
                $aliasCounts[$mailboxId] = ($aliasCounts[$mailboxId] ?? 0) + 1;
            }
        }

        $now = now();
        $syncedAddresses = [];

        foreach ($mailboxes as $box) {
            $address = $box['address'] ?? null;
            if (!$address) {
                continue;
            }
            $syncedAddresses[] = $address;

            MailAccount::updateOrCreate(
                ['address' => $address],
                [
                    'resource_id' => $box['id'] ?? null,
                    'status' => $box['status'] ?? null,
                    'storage_used' => $box['usage']['storage_used'] ?? 0,
                    'storage_quota' => $box['usage']['storage_quota'] ?? 0,
                    'messages_used' => $box['usage']['messages_used'] ?? 0,
                    'messages_quota' => $box['usage']['messages_quota'] ?? 0,
                    'aliases_count' => $aliasCounts[$box['id'] ?? ''] ?? ($box['counts']['aliases'] ?? 0),
                    'is_catchall' => $box['is_catchall'] ?? false,
                    'synced_at' => $now,
                ]
            );
        }

        // Authoritative sync: remove local rows Hostinger no longer returns.
        if (!empty($syncedAddresses)) {
            MailAccount::whereNotIn('address', $syncedAddresses)->delete();
        }

        MailSetting::setValue('hostinger_domain', $order['domain']['name'] ?? 'hforg.in');
        MailSetting::setValue('hostinger_plan', $order['plan']['title'] ?? ($order['plan']['name'] ?? null));
        MailSetting::setValue('hostinger_expires_at', $order['expires_at'] ?? null);
        MailSetting::setValue('hostinger_last_sync', now()->toDateTimeString());

        return [
            'synced' => count($syncedAddresses),
            'aliases' => count($aliases),
            'domain' => $order['domain']['name'] ?? null,
        ];
    }

    /**
     * GET a paginated list endpoint and return all rows.
     */
    protected function fetchAll(string $token, string $path): array
    {
        $rows = [];
        $page = 1;

        do {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(30)
                ->get($this->baseUrl . $path, ['page' => $page]);

            if ($response->failed()) {
                throw new \RuntimeException('Hostinger API error ' . $response->status() . ' on ' . $path . ': ' . str($response->body())->limit(300));
            }

            $data = $response->json('data') ?? [];
            $rows = array_merge($rows, is_array($data) ? $data : []);

            $perPage = (int) ($response->json('meta.per_page') ?: count($data) ?: 15);
            $total = (int) ($response->json('meta.total') ?? count($rows));
            $page++;
        } while (count($rows) < $total && $page <= 20);

        return $rows;
    }
}
