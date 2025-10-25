<?php

namespace App\Mail;

use App\Models\Vendor;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public Vendor $vendor;
    public User $user;
    public ?string $temporaryPassword;
    public string $loginUrl;
    public ?string $setupUrl;
    public ?string $logoUrl;

    public function __construct(Vendor $vendor, User $user, ?string $temporaryPassword, string $loginUrl, ?string $logoUrl = null, ?string $setupUrl = null)
    {
        $this->vendor = $vendor;
        $this->user = $user;
        $this->temporaryPassword = $temporaryPassword;
        $this->loginUrl = $loginUrl;
        $this->setupUrl = $setupUrl;
        $this->logoUrl = $logoUrl;
    }

    public function build()
    {
        $appName = config('app.name', 'Toonga');
        $appUrl = rtrim((string) config('app.url', url('/')), '/');

        return $this->subject('Your ' . $appName . ' Vendor Account Credentials')
            ->view('emails.vendor_credentials')
            ->text('emails.vendor_credentials_plain')
            ->with([
                'vendor' => $this->vendor,
                'user' => $this->user,
                'temporaryPassword' => $this->temporaryPassword,
                'loginUrl' => $this->loginUrl,
                'setupUrl' => $this->setupUrl,
                'logoUrl' => $this->logoUrl,
                'appName' => $appName,
                'appUrl' => $appUrl,
            ]);
    }
}
