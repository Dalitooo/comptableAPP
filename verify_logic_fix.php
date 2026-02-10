<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Bill;
use App\Models\JournalEntry;
use App\Http\Controllers\JournalEntryController;
use App\Services\OcrService;

$bill = Bill::with('user')->first();
if (!$bill) {
    echo "No bills found.\n";
    exit(1);
}

echo "Testing 19% TVA and Client Account for Bill owned by: {$bill->user->name}\n";

// Clear previous entries
JournalEntry::where('bill_id', $bill->id)->delete();

// Call the store method
$controller = new JournalEntryController(new OcrService());
$controller->store($bill->id);

// Check results
$entry = JournalEntry::where('bill_id', $bill->id)->first();

if ($entry) {
    echo "SUCCESS: Journal Entry created!\n";
    echo "Client Name Used for Accounts: {$entry->debit_account}\n";
    echo "Amount HT: {$entry->amount_ht}\n";
    echo "TVA: {$entry->tva}\n";
    echo "Amount TTC: {$entry->amount}\n";

    // 19% Check
    $expectedTVA = round($entry->amount_ht * 0.19, 2);
    if (abs($entry->tva - $expectedTVA) < 0.01) {
        echo "VERIFICATION: TVA is correctly 19% of HT ({$expectedTVA})!\n";
    } else {
        echo "ERROR: TVA ({$entry->tva}) is NOT 19% of HT ({$expectedTVA}).\n";
    }

    if ($entry->debit_account === $bill->user->name) {
        echo "VERIFICATION: Debit account matches Client Name!\n";
    } else {
        echo "ERROR: Debit account ({$entry->debit_account}) does not match Client Name ({$bill->user->name}).\n";
    }
} else {
    echo "ERROR: Journal Entry was not created.\n";
    exit(1);
}
