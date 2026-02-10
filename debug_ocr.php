<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\OcrService;

class OcrDebugger extends OcrService
{
    public function debugParse($text)
    {
        $lines = explode("\n", $text);

        $reflection = new \ReflectionClass(parent::class);

        $methods = [
            'invoice_number' => 'parseInvoiceNumber',
            'supplier_name' => 'parseSupplier',
            'amount_ht' => 'parseAmountHT',
            'tva' => 'parseTVA',
            'amount_ttc' => 'parseAmountTTC',
        ];

        $results = [];
        foreach ($methods as $key => $methodName) {
            $method = $reflection->getMethod($methodName);
            $method->setAccessible(true);
            if ($key === 'supplier_name') {
                $results[$key] = $method->invoke($this, $lines);
            } else {
                $results[$key] = $method->invoke($this, $text);
            }
        }

        return $results;
    }
}

$debugger = new OcrDebugger();
$testText = "Facture FACTU RE mouldi / mouldi\nHT: 0.00\nTVA: 0.00\nTTC: 0.00";

echo "Testing with text:\n$testText\n\n";
$result = $debugger->debugParse($testText);
print_r($result);

$testText2 = "FACTU RE N 12345\nmouldi\nTotal 1500,00";
echo "\nTesting with text 2:\n$testText2\n\n";
$result2 = $debugger->debugParse($testText2);
print_r($result2);
