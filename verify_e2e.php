<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Bill;
use App\Models\JournalEntry;
use App\Http\Controllers\JournalEntryController;
use App\Services\OcrService;

// Ensure we have a bill with a valid path (handled in verify_fix.php)
$bill = Bill::first();
if (!$bill) {
    echo "No bills found.\n";
    exit(1);
}

echo "Simulating OCR trigger for Bill ID: {$bill->id}...\n";

// Clear previous journal entries for this bill to ensure a clean test
JournalEntry::where('bill_id', $bill->id)->delete();

// Call the controller method
$controller = new JournalEntryController(new OcrService());
$controller->store($bill->id);

// Check if Journal Entry was created
$entry = JournalEntry::where('bill_id', $bill->id)->first();

if ($entry) {
    echo "SUCCESS: Journal Entry created!\n";
    echo "Date: {$entry->date}\n";
    echo "Description: {$entry->description}\n";
    echo "Amount: {$entry->amount}\n";
} else {
    echo "ERROR: Journal Entry was not created.\n";
    exit(1);
}

// Test PDF generation view render
echo "Verifying PDF view rendering...\n";
try {
    $view = view('pdf.journal_entry', ['journalEntry' => $entry])->render();
    echo "SUCCESS: PDF template rendered correctly.\n";
} catch (\Exception $e) {
    echo "ERROR: PDF template rendering failed: " . $e->getMessage() . "\n";
    exit(1);
}
