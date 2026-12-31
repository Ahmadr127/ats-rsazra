<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TemplatedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $body;

    public string $bodyHtml;

    public string $key;

    /** @var array<int, array{disk: string, path: string, name: string|null, mime: string|null}> */
    public array $attachmentPayloads;

    /**
     * Attachment disk "public_path" resolves the path against the web
     * root (public/), for static assets that must ship with the codebase;
     * any other disk name is a Laravel filesystem disk (e.g. "public").
     *
     * @param  array<int, array{disk?: string, path: string, name?: string|null, mime?: string|null}>  $attachments
     */
    public function __construct(string $emailSubject, string $body, string $key, array $attachments = [])
    {
        $this->subject = $emailSubject;
        $this->body = $body;
        $this->bodyHtml = self::linkify($body);
        $this->key = $key;
        $this->attachmentPayloads = array_values(array_map(fn (array $attachment): array => [
            'disk' => $attachment['disk'] ?? 'public',
            'path' => $attachment['path'],
            'name' => $attachment['name'] ?? null,
            'mime' => $attachment['mime'] ?? null,
        ], $attachments));
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.templated');
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return array_map(function (array $attachment): Attachment {
            $file = $attachment['disk'] === 'public_path'
                ? Attachment::fromPath(public_path($attachment['path']))
                : Attachment::fromStorageDisk($attachment['disk'], $attachment['path']);

            if ($attachment['name']) {
                $file = $file->as($attachment['name']);
            }

            if ($attachment['mime']) {
                $file = $file->withMime($attachment['mime']);
            }

            return $file;
        }, $this->attachmentPayloads);
    }

    /**
     * Escape the plain-text body, then turn URLs into anchor tags so mail
     * clients always linkify them correctly (escaped &amp; in href is valid
     * HTML and decodes back to & on click, keeping signed URLs intact).
     */
    private static function linkify(string $text): string
    {
        $escaped = htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return preg_replace_callback(
            '/https?:\/\/[^\s<]+/u',
            fn (array $match) => '<a href="'.$match[0].'" style="color:#007774;">'.$match[0].'</a>',
            $escaped
        );
    }
}
