<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\OcrService;
use App\Models\Bill;

$bill = Bill::first();

if (!$bill) {
    echo "ERROR: No bills found in database.\n";
    exit(1);
}

echo "Testing OCR for Bill ID: " . $bill->id . "\n";
echo "Image Path: " . $bill->picture_path . "\n";

$service = new OcrService();
$data = $service->extractData($bill->picture_path);

echo "Extracted Data:\n";
print_r($data);
