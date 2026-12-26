<?php

namespace App\Listeners;

use App\Models\SentEmail;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Mime\Address;

class RecordSentEmail
{
    /**
     * Record outgoing mail into the local Sent Emails inbox for UI preview.
     */
    public function handle(MessageSent $event): void
    {
        if (! Schema::hasTable('sent_emails')) {
            return;
        }

        $email = $event->message;

        $recipients = collect($email->getTo())
            ->map(static fn (Address $address): string => $address->getAddress())
            ->implode(', ');

        $body = $email->getHtmlBody() ?: ($email->getTextBody() ?: '');

        SentEmail::create([
            'to' => $recipients !== '' ? $recipients : 'unknown',
            'subject' => (string) ($email->getSubject() ?? '(No Subject)'),
            'html_body' => (string) $body,
        ]);
    }
}
