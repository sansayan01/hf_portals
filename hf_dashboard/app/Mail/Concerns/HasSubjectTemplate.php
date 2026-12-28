<?php

namespace App\Mail\Concerns;

use App\Models\MailBodyOverride;
use App\Models\MailSetting;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Allows the subject line of a mailable to be overridden from the
 * dashboard (Mail Logs -> Sender Routing), stored in mail_settings
 * under key "subject.{purpose}". Supported placeholders, e.g.:
 * {name} {email} {employee_id} {amount} {receipt}
 */
trait HasSubjectTemplate
{
    protected function templatedSubject(string $purpose, string $default, array $variables = []): string
    {
        try {
            if (Schema::hasTable('mail_settings')) {
                $template = MailSetting::getValue('subject.' . $purpose);
                if ($template) {
                    $replacements = [];
                    foreach ($variables as $key => $value) {
                        $replacements['{' . $key . '}'] = $value ?? '';
                    }

                    return strtr($template, $replacements);
                }
            }
        } catch (\Throwable $e) {
            // fall through to default subject
        }

        return $default;
    }

    /**
     * Render the dashboard body override for a purpose if one exists,
     * otherwise fall back to the default blade view. Attachments defined
     * by the mailable (e.g. Offer Letter PDF) are unaffected.
     */
    protected function templatedContent(string $purpose, string $defaultView, array $data = []): Content
    {
        try {
            if (Schema::hasTable('mail_body_overrides')) {
                $body = MailBodyOverride::where('purpose', $purpose)->value('body_template');
                if ($body) {
                    $html = Blade::render($body, $data);

                    return new Content(htmlString: $html);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Mail body override render failed for ' . $purpose . ': ' . $e->getMessage());
        }

        return new Content(view: $defaultView);
    }
}
