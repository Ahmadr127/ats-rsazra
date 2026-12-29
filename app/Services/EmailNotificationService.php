<?php

namespace App\Services;

use App\Mail\TemplatedMail;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailNotificationService
{
    /**
     * Dispatch an email notification using a stored template.
     *
     * @param  string  $key  Template key (e.g. 'lamaran_diterima')
     * @param  string  $toEmail  Recipient email address
     * @param  array<string, string>  $payload  Placeholder values keyed by placeholder name (e.g. ['nama_kandidat' => 'Budi'])
     * @param  array<int, array{disk?: string, path: string, name?: string|null, mime?: string|null}>  $attachments
     */
    public function dispatch(string $key, string $toEmail, array $payload = [], array $attachments = []): bool
    {
        $template = EmailTemplate::where('key', $key)->first();

        if (! $template) {
            Log::error('Email template not found, email skipped', [
                'template_key' => $key,
                'to' => $toEmail,
            ]);

            return false;
        }

        $subject = $this->render($template->subjek, $payload);
        $body = $this->render($template->isi, $payload);

        Mail::to($toEmail)->queue(new TemplatedMail($subject, $body, $key, $attachments));

        return true;
    }

    /**
     * Replace {placeholder} tokens in a string with payload values.
     *
     * @param  array<string, string>  $payload
     */
    public function render(string $text, array $payload): string
    {
        return preg_replace_callback('/\{(\w+)\}/', fn (array $m) => $payload[$m[1]] ?? $m[0], $text);
    }
}
