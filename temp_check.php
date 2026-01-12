<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$offer = App\Models\ReelProduct::with(['reel.vendorProfile','reel.vendor','vendor','product','ticket','ticket.seats'])->where('reel_id',4)->orderByDesc('id')->first();
if (!$offer) {
    echo "No offer found for reel 4\n";
    exit;
}
$vendor = $offer->reel->vendorProfile ?: $offer->vendor;
$vendorName = $vendor->business_name ?? $vendor->name ?? 'unknown';
$ticket = $offer->ticket;
$seatCount = $ticket ? $ticket->seats()->count() : 0;
$availableSeats = $ticket ? $ticket->seats()->where('is_sold', false)->where('is_reserved', false)->count() : 0;

echo "Offer ID: {$offer->id}\n";
echo "Vendor: {$vendorName}\n";
echo "Ticket ID: " . ($ticket->id ?? 'none') . "\n";
echo "Seat mode: " . ($ticket->seat_mode ?? 'n/a') . "\n";
echo "Total seats: {$seatCount}\n";
echo "Available seats: {$availableSeats}\n";
?>
