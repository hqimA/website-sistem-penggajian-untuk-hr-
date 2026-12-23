<?php

namespace Tests\Unit;

use App\Services\WhatsappBusinessService;
use Tests\TestCase;

class WhatsappBusinessServiceTest extends TestCase
{
    public function test_it_builds_public_pdf_url_without_duplicate_prefix(): void
    {
        $service = new WhatsappBusinessService();
        $url = $service->buildDocumentUrl(public_path('slip-gaji-123.pdf'));

        $this->assertSame(url('slip-gaji-123.pdf'), $url);
    }

    public function test_it_falls_back_when_config_is_missing(): void
    {
        $service = new WhatsappBusinessService();
        $result = $service->sendPdf('081234567890', public_path('dummy.pdf'), 'Budi', '2026-07', '5000000');

        $this->assertFalse($result['success']);
        $this->assertSame('fallback', $result['mode']);
    }
}
