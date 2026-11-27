<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public string $channelLabel,
        public int $expiresMinutes,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode OTP BookArena',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.otp',
            with: [
                'code' => $this->code,
                'channelLabel' => $this->channelLabel,
                'expiresMinutes' => $this->expiresMinutes,
            ],
        );
    }
}
