<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$settings = App\Models\ContractSetting::getAllSettings();
echo "commission_paragraph:\n";
if (isset($settings['commission_paragraph'])) {
    echo substr($settings['commission_paragraph'], 0, 1000) . "\n\n";
} else {
    echo "MISSING\n\n";
}
echo "default_commission_rate: " . ($settings['default_commission_rate'] ?? 'MISSING') . "\n";

