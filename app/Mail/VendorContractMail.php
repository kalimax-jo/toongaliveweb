<?php

namespace App\Mail;

use App\Models\Vendor;
use App\Models\VendorContract;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorContractMail extends Mailable
{
    use Queueable, SerializesModels;

    public Vendor $vendor;
    public VendorContract $contract;

    public function __construct(Vendor $vendor, VendorContract $contract)
    {
        $this->vendor = $vendor;
        $this->contract = $contract;
    }

    public function build()
    {
        $appName = config('app.name', 'Toonga');
        $appUrl = rtrim((string) config('app.url', url('/')), '/');

        // Resolve logo from settings or env fallback
        $logoSetting = null;
        try { $logoSetting = Setting::get('site_logo'); } catch (\Throwable $e) { $logoSetting = null; }
        $logoUrl = env('MAIL_LOGO_URL');
        if (!$logoUrl && $logoSetting) {
            $logoUrl = str_starts_with($logoSetting, 'http')
                ? $logoSetting
                : ($appUrl . '/storage/' . ltrim($logoSetting, '/'));
        }

        return $this->subject('Welcome to Toonga — Action Required: Review Your Partnership Contract')
            ->view('emails.vendor_contract')
            ->text('emails.vendor_contract_plain')
            ->with([
                'vendor' => $this->vendor,
                'contract' => $this->contract,
                'contractUrl' => $this->contract->getContractUrl(),
                'appName' => $appName,
                'appUrl' => $appUrl,
                'logoUrl' => $logoUrl,
            ]);
    }
}
