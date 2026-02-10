<?php

namespace App\Services;

use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class OcrService
{
    /**
     * Extract data (date, total amount, etc.) from an image.
     */
    public function extractData(string $path): array
    {
        $fullPath = storage_path('app/public/' . $path);

        if (!file_exists($fullPath)) {
            return $this->getDefaultData();
        }

        try {
            $ocr = new TesseractOCR($fullPath);

            $tesseractPath = env('TESSERACT_PATH');
            if ($tesseractPath) {
                $ocr->executable($tesseractPath);
            }

            $text = $ocr->run();
            $lines = explode("\n", $text);

            $data = [
                'invoice_number' => $this->parseInvoiceNumber($text),
                'supplier_name' => $this->parseSupplier($lines),
                'date' => $this->parseDate($text),
                'description' => 'Facture automatisée via OCR',
                'amount_ht' => $this->parseAmountHT($text),
                'tva' => $this->parseTVA($text),
                'amount' => $this->parseAmountTTC($text),
                'debit_account' => '600000',
                'credit_account' => '401000',
            ];

            // Clean data
            $data['description'] = $data['supplier_name'] ? 'Facture ' . $data['supplier_name'] : $data['description'];

            // Fix TVA at 19% of HT if not explicitly found or always?
            // "fix tva 19 %" implies a fixed rule.
            if ($data['amount_ht'] > 0) {
                $data['tva'] = $data['amount_ht'] * 0.19;
            }

            // Ensure TTC is correct
            $data['amount'] = $data['amount_ht'] + $data['tva'];

            return $data;

        } catch (\Exception $e) {
            return $this->getDefaultData();
        }
    }

    private function parseInvoiceNumber(string $text): ?string
    {
        // Improved regex: handle "FACTU RE", "FACTURE", more separators, and min 3 chars for the number
        if (preg_match('/(?:FAC\s*(?:TU\s*RE|TURE)|Invoice|Bill|Ref|N°)\s*(?:n[o°]|[#:]|num|number)?\s*([A-Z0-9\-_]{3,})/i', $text, $matches)) {
            return $matches[1];
        }
        return null;
    }

    private function parseSupplier(array $lines): ?string
    {
        // Usually the first line with real text is the supplier
        foreach ($lines as $line) {
            $cleaned = trim($line);

            // Skip lines that are too short or contain only noise
            if (strlen($cleaned) <= 3)
                continue;

            // If the line contains "Facture" or other keywords but ALSO has other significant text, it might be the supplier
            // However, usually "Facture XXX" is at the top. 
            // Let's try to remove keywords and see if what's left is a good candidate.
            $keywords = ['Facture', 'Invoice', 'Page', 'Date', 'Ref', 'Total', 'Net', 'HT', 'TVA', 'Tax'];
            $stripped = $cleaned;
            foreach ($keywords as $kw) {
                $stripped = preg_replace('/' . $kw . '/i', '', $stripped);
            }
            $stripped = trim(preg_replace('/[^\w\s]/', '', $stripped));

            // If stripped version still has substantial text and doesn't look like an amount/date
            if (
                strlen($stripped) > 3 &&
                !preg_match('/\d+[\s,.]+\d{2}$/', $cleaned) &&
                !preg_match('/\d{2}[\/\-]\d{2}[\/\-]\d{4}/', $cleaned)
            ) {
                // If the original line had "Facture" but the stripped part is long, return the stripped part or the whole line?
                // Returning the whole line is safer for context, but let's be smart.
                return $cleaned;
            }
        }
        return null;
    }

    private function parseDate(string $text): string
    {
        if (preg_match('/\d{2}[\/\-]\d{2}[\/\-]\d{4}/', $text, $matches)) {
            try {
                return Carbon::parse(str_replace('/', '-', $matches[0]))->format('Y-m-d');
            } catch (\Exception $e) {
            }
        }
        return now()->format('Y-m-d');
    }

    private function parseAmountHT(string $text): float
    {
        if (preg_match('/(?:HT|Hors Taxe)\s*[:]?\s*(\d+(?:[\s,.]+\d{2})?)/i', $text, $matches)) {
            return $this->sanitizeAmount($matches[1]);
        }
        return 0.00;
    }

    private function parseTVA(string $text): float
    {
        if (preg_match('/(?:TVA|Tax|VAT)\s*[:]?\s*(\d+(?:[\s,.]+\d{2})?)/i', $text, $matches)) {
            return $this->sanitizeAmount($matches[1]);
        }
        return 0.00;
    }

    private function parseAmountTTC(string $text): float
    {
        // Try Total TTC first
        if (preg_match('/(?:TTC|Total|Net|Payable)\s*[:]?\s*(\d+(?:[\s,.]+\d{2})?)/i', $text, $matches)) {
            return $this->sanitizeAmount($matches[1]);
        }

        // Fallback to finding the largest amount
        preg_match_all('/\d+[,.]\d{2}/', $text, $matches);
        if (!empty($matches[0])) {
            $amounts = array_map(function ($val) {
                return $this->sanitizeAmount($val);
            }, $matches[0]);
            return max($amounts);
        }

        return 0.00;
    }

    private function sanitizeAmount(string $value): float
    {
        // Remove spaces, currency symbols like DT, €, $
        $cleaned = preg_replace('/[^\d,.]/', '', $value);

        // Handle cases with multiple dots/commas (thousands separator)
        // If there are multiple dots/commas, the last one is likely the decimal separator
        $lastComma = strrpos($cleaned, ',');
        $lastDot = strrpos($cleaned, '.');

        if ($lastComma !== false && $lastDot !== false) {
            if ($lastComma > $lastDot) {
                // Dot is thousand separator, Comma is decimal
                $cleaned = str_replace('.', '', $cleaned);
                $cleaned = str_replace(',', '.', $cleaned);
            } else {
                // Comma is thousand separator, Dot is decimal
                $cleaned = str_replace(',', '', $cleaned);
            }
        } elseif ($lastComma !== false) {
            // Only comma present, check if it looks like decimal (2 digits after)
            if (strlen($cleaned) - $lastComma - 1 == 2) {
                $cleaned = str_replace(',', '.', $cleaned);
            } else {
                // Probably thousand separator
                $cleaned = str_replace(',', '', $cleaned);
            }
        } elseif ($lastDot !== false) {
            // Only dot present, check if it looks like decimal
            if (strlen($cleaned) - $lastDot - 1 == 2) {
                // Keep as is
            } else {
                $cleaned = str_replace('.', '', $cleaned);
            }
        }

        return (float) $cleaned;
    }

    private function getDefaultData(): array
    {
        return [
            'invoice_number' => null,
            'supplier_name' => null,
            'date' => now()->format('Y-m-d'),
            'description' => 'Facture (OCR échoué)',
            'amount_ht' => 0.00,
            'tva' => 0.00,
            'amount' => 0.00,
            'debit_account' => '600000',
            'credit_account' => '401000',
        ];
    }
}