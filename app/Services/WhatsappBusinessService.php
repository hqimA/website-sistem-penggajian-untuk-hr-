<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsappBusinessService
{
    /**
     * Mengirim file PDF slip gaji ke WhatsApp menggunakan WhatsApp Business API.
     */
    public function sendPdf(string $phone, string $pdfPath, string $employeeName, string $monthYear, string|int|float $salary): array
    {
        $token = env('WHATSAPP_ACCESS_TOKEN');
        $phoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID');
        $apiVersion = env('WHATSAPP_API_VERSION', 'v18.0');

        if (empty($token) || empty($phoneNumberId)) {
            return [
                'success' => false,
                'mode' => 'fallback',
                'message' => 'Konfigurasi WhatsApp Business belum lengkap.',
            ];
        }

        if (!is_file($pdfPath) || !is_readable($pdfPath)) {
            return [
                'success' => false,
                'mode' => 'fallback',
                'message' => 'File PDF tidak dapat dibaca.',
            ];
        }

        $filename = basename($pdfPath);
        $uploadUrl = "https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/media";
        $messageUrl = "https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/messages";

        try {
            $uploadResponse = Http::withToken($token)
                ->asMultipart()
                ->post($uploadUrl, [
                    'messaging_product' => 'whatsapp',
                    'file' => new \CURLFile($pdfPath, 'application/pdf', $filename),
                ]);

            if (!$uploadResponse->successful()) {
                return [
                    'success' => false,
                    'mode' => 'fallback',
                    'message' => $uploadResponse->body(),
                ];
            }

            $mediaId = data_get($uploadResponse->json(), 'id');

            if (empty($mediaId)) {
                return [
                    'success' => false,
                    'mode' => 'fallback',
                    'message' => 'WhatsApp gagal mengunggah file PDF.',
                ];
            }

            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $this->normalizePhone($phone),
                'type' => 'document',
                'document' => [
                    'id' => $mediaId,
                ],
                'caption' => "Assalamualaikum {$employeeName}, slip gaji bulan {$monthYear} sebesar Rp {$salary} sudah tersedia.",
            ];

            $messageResponse = Http::withToken($token)->post($messageUrl, $payload);

            if ($messageResponse->successful()) {
                return [
                    'success' => true,
                    'mode' => 'api',
                    'message' => 'PDF berhasil dikirim melalui WhatsApp Business API.',
                ];
            }

            return [
                'success' => false,
                'mode' => 'fallback',
                'message' => $messageResponse->body(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'mode' => 'fallback',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Membuat URL file PDF yang dapat dibuka langsung dari browser.
     */
    public function buildDocumentUrl(string $pdfPath): string
    {
        $filename = basename($pdfPath);

        return url($filename);
    }

    /**
     * Menormalkan nomor telepon agar sesuai format internasional WhatsApp.
     */
    protected function normalizePhone(string $phone): string
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone) ?? '';

        if (empty($cleanPhone)) {
            return '';
        }

        if (strlen($cleanPhone) === 11 && str_starts_with($cleanPhone, '0')) {
            return '62'.substr($cleanPhone, 1);
        }

        if (!str_starts_with($cleanPhone, '62')) {
            return '62'.$cleanPhone;
        }

        return $cleanPhone;
    }
}
