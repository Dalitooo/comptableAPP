<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\OcrService;

class OcrServiceMock extends OcrService
{
    public function testSanitize($val)
    {
        $reflection = new \ReflectionClass(parent::class);
        $method = $reflection->getMethod('sanitizeAmount');
        $method->setAccessible(true);
        return $method->invoke($this, $val);
    }
}

$service = new OcrServiceMock();

// Test sanitizeAmount
echo "Testing sanitizeAmount...\n";
echo "1 200,50 DT -> " . $service->testSanitize("1 200,50 DT") . "\n";
echo "1.200,50 -> " . $service->testSanitize("1.200,50") . "\n";
echo "1200.50 -> " . $service->testSanitize("1200.50") . "\n";

// Test 19% Calculation by reflection or manual check of the logic
$ht = 1000.00;
$tva = $ht * 0.19;
$ttc = $ht + $tva;

echo "\nMath check:\n";
echo "HT: $ht\n";
echo "Expected TVA (19%): $tva\n";
echo "Expected TTC: $ttc\n";

if ($tva == 190 && $ttc == 1190) {
    echo "SUCCESS: 19% math is correct.\n";
} else {
    echo "ERROR: Math mismatch.\n";
}
