<?php
// Simple cURL multipart/form-data test against /api/admin/products/{id} (no auth assumed for local testing)
$id = 2;
$url = "http://127.0.0.1:8000/api/admin/products/{$id}";

$data = [
    'name' => 'API Product (multipart)',
    'description' => 'desc',
    'price' => '21.00',
    'category_id' => 10,
    'vendor_id' => 4,
    'status' => 'active',
    'quantity' => '30',
    'featured' => '1',
    'cashback_enabled' => '1',
    'cashback_percentage' => '2.0'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url . '?_method=PUT');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HEADER, true);
$result = curl_exec($ch);
$info = curl_getinfo($ch);
curl_close($ch);

echo "HTTP Status: " . $info['http_code'] . "\n";
echo $result; 
