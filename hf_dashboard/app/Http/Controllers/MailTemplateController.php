<?php

namespace App\Http\Controllers;

use App\Models\MailBodyOverride;
use App\Models\MailLog;
use App\Models\MailSetting;
use App\Services\MailTemplatePreviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MailTemplateController extends Controller
{
    public function index()
    {
        $this->ensureSuperAdmin();

        $hasOverrides = Schema::hasTable('mail_body_overrides');
        $hasSettings = Schema::hasTable('mail_settings');

        $templates = collect(MailLog::SYSTEM_TEMPLATES)->map(function ($meta, $purpose) use ($hasOverrides, $hasSettings) {
            $override = $hasOverrides ? MailBodyOverride::with('updater.profile')->where('purpose', $purpose)->first() : null;

            return array_merge($meta, [
                'purpose' => $purpose,
                'has_override' => (bool) ($override && $override->body_template),
                'body' => $override->body_template ?? '',
                'subject_template' => $hasSettings ? (MailSetting::getValue('subject.' . $purpose) ?? '') : '',
                'routing_mailer' => $hasSettings ? (MailSetting::getValue('route.' . $purpose) ?? '') : '',
                'updated_by' => $override?->updater?->profile?->full_name ?? $override?->updater?->email,
                'updated_at' => $override?->updated_at,
            ]);
        })->values();

        return view('admin.mail_templates.index', compact('templates'));
    }

    public function preview(string $purpose)
    {
        $this->ensureSuperAdmin();

        if (!isset(MailLog::SYSTEM_TEMPLATES[$purpose])) {
            abort(404);
        }

        try {
            $html = app(MailTemplatePreviewService::class)->render($purpose);

            return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
        } catch (\Throwable $e) {
            return response('<pre style="font-family:sans-serif;padding:20px;color:#b91c1c;">Preview failed: ' . e($e->getMessage()) . '</pre>', 500, ['Content-Type' => 'text/html; charset=UTF-8']);
        }
    }

    public function update(Request $request, string $purpose)
    {
        $this->ensureSuperAdmin();

        if (!isset(MailLog::SYSTEM_TEMPLATES[$purpose])) {
            abort(404);
        }

        $validated = $request->validate([
            'subject_template' => 'nullable|string|max:255',
            'body_template' => 'nullable|string|max:50000',
        ]);

        MailSetting::setValue('subject.' . $purpose, $validated['subject_template'] ?? null);

        if (!empty(trim($validated['body_template'] ?? ''))) {
            MailBodyOverride::updateOrCreate(
                ['purpose' => $purpose],
                ['body_template' => $validated['body_template'], 'updated_by' => auth()->id()]
            );
        } else {
            MailBodyOverride::where('purpose', $purpose)->delete();
        }

        return back()->with('success', 'Template saved. Agle mails par naya design apply hoga.');
    }

    public function restore(string $purpose)
    {
        $this->ensureSuperAdmin();

        if (!isset(MailLog::SYSTEM_TEMPLATES[$purpose])) {
            abort(404);
        }

        MailBodyOverride::where('purpose', $purpose)->delete();
        MailSetting::where('key', 'subject.' . $purpose)->delete();

        return back()->with('success', 'Default template restored (code wala design).');
    }

    protected function ensureSuperAdmin(): void
    {
        if (!auth()->user()?->isSuperAdmin()) {
            abort(403);
        }
    }
}
