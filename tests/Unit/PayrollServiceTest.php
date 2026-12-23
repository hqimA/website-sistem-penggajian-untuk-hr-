<?php

namespace Tests\Unit;

use App\Services\PayrollService;
use PHPUnit\Framework\TestCase;

class PayrollServiceTest extends TestCase
{
    public function test_it_calculates_salary_from_base_salary_allowance_and_deduction(): void
    {
        $service = new PayrollService();

        $result = $service->calculate(3000000, 20, 1000000, 0);

        $this->assertEqualsWithDelta(3000000.0, $result['daily_salary'], 0.01);
        $this->assertEqualsWithDelta(3000000.0, $result['attendance_salary'], 0.01);
        $this->assertEqualsWithDelta(4000000.0, $result['gross_salary'], 0.01);
    }
}
