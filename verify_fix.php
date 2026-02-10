<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Bill;
use App\Services\OcrService;

// Update first bill to point to an existing image
$bill = Bill::first();
if ($bill) {
    $bill->picture_path = 'bills/HOeGBkFLBDuFLsUuj8pPfU9oanVTwiMzSm2tDf2v.jpg';
    $bill->save();
    echo "Updated Bill ID {$bill->id} path to an existing image.\n";
} else {
    echo "No bills found in database.\n";
    exit(1);
}

// Test OCR
echo "Running OCR test...\n";
$service = new OcrService();
$data = $service->extractData($bill->picture_path);

echo "Extracted Data:\n";
print_r($data);

if ($data['amount'] > 0 || $data['description'] !== 'Facture (OCR échoué)') {
    echo "SUCCESS: OCR extraction seems to be working.\n";
} else {
    echo "WARNING: OCR extracted 0 or failed. Check if Tesseract is correctly installed and image has text.\n";
}
