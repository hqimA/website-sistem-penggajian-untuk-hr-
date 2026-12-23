<?php

namespace App\Services;

class PayrollService
{
    /**
     * Menghitung komponen gaji berdasarkan gaji dasar, tunjangan, dan potongan.
     */
    public function calculate(float $baseSalary, int $presentDays, float $allowance = 0, float $deduction = 0): array
    {
        $grossSalary = (float) $baseSalary + (float) $allowance - (float) $deduction;

        return [
            'daily_salary' => round((float) $baseSalary, 2),
            'attendance_salary' => round((float) $baseSalary, 2),
            'gross_salary' => round($grossSalary, 2),
        ];
    }
}
