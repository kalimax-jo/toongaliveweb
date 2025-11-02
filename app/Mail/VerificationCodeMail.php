<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $code;
    public ?string $recipientName;

    /**
     * Create a new message instance.
     */
    public function __construct(string $code, ?string $recipientName = null)
    {
        $this->code = $code;
        $this->recipientName = $recipientName;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Toonga Verification Code')
            ->view('emails.verification_code')
            ->with([
                'code' => $this->code,
                'name' => $this->recipientName,
                'expiresMinutes' => (int) (env('OTP_EXP_MINUTES', 10)),
            ]);
    }
}

