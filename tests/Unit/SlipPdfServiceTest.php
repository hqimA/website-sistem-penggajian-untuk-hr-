<?php

namespace Tests\Unit;

use App\Models\Employee;
use App\Models\Payroll;
use App\Services\SlipPdfService;
use Tests\TestCase;

class SlipPdfServiceTest extends TestCase
{
    public function test_it_generates_pdf_file_for_payroll(): void
    {
        $employee = new Employee(['name' => 'Budi', 'phone' => '081234567890']);
        $payroll = new Payroll([
            'month_year' => '2026-07',
            'base_salary' => 5000000,
            'allowance' => 500000,
            'deduction' => 250000,
            'gross_salary' => 5250000,
        ]);
        $payroll->forceFill(['id' => 999]);
        $payroll->setRelation('employee', $employee);

        $service = new SlipPdfService();
        $path = $service->generate($payroll);

        $this->assertFileExists($path);
        $this->assertStringEndsWith('.pdf', $path);
        $this->assertStringContainsString('slip-gaji-999.pdf', $path);
        $this->assertGreaterThan(100, filesize($path));

        @unlink($path);
    }
}
