<?php

namespace App\Services;

class WhatsappPdfService
{
    /**
     * Membangun tautan WhatsApp yang membawa pesan beserta lampiran PDF slip gaji.
     */
    public function buildLink(string $phone, string $pdfUrl, string $employeeName, string $monthYear, string|int|float $salary): string
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone) ?? '';

        if (empty($cleanPhone)) {
            return '';
        }

        if (strlen($cleanPhone) === 11 && str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62'.substr($cleanPhone, 1);
        } elseif (!str_starts_with($cleanPhone, '62')) {
            $cleanPhone = '62'.$cleanPhone;
        }

        $message = urlencode("Assalamualaikum {$employeeName},\n\nSlip gaji bulan {$monthYear} sebesar Rp {$salary} sudah tersedia.\n\nBuka lampiran PDF berikut:\n{$pdfUrl}\n\nTerima kasih.");

        return "https://wa.me/{$cleanPhone}?text={$message}";
    }
}
