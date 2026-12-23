<?php

namespace Tests\Unit;

use App\Services\WhatsappPdfService;
use Tests\TestCase;

class WhatsappPdfServiceTest extends TestCase
{
    public function test_it_builds_whatsapp_link_for_pdf(): void
    {
        $service = new WhatsappPdfService();
        $url = $service->buildLink('6281234567890', 'https://example.test/slip.pdf', 'Budi', '2026-07', '5000000');

        $this->assertStringStartsWith('https://wa.me/', $url);
        $this->assertStringContainsString('6281234567890', $url);
        $this->assertStringContainsString('slip.pdf', $url);
    }
}
