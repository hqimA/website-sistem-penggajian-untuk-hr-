<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\User;
use Tests\TestCase;

class SchemaCompatibilityTest extends TestCase
{
    public function test_user_model_maps_name_to_nama_column(): void
    {
        $user = new User(['name' => 'HR Admin']);

        $this->assertSame('HR Admin', $user->name);
        $this->assertSame('HR Admin', $user->getAttribute('nama'));
    }

    public function test_employee_model_maps_legacy_properties_to_current_columns(): void
    {
        $employee = new Employee([
            'name' => 'Budi',
            'phone' => '081234567890',
            'position' => 'Staff',
            'account_number' => '123456789',
        ]);

        $this->assertSame('Budi', $employee->name);
        $this->assertSame('081234567890', $employee->phone);
        $this->assertSame('Staff', $employee->position);
        $this->assertSame('123456789', $employee->account_number);
        $this->assertSame('Budi', $employee->getAttribute('nama'));
        $this->assertSame('081234567890', $employee->getAttribute('no_telp'));
        $this->assertSame('Staff', $employee->getAttribute('jabatan'));
        $this->assertSame('123456789', $employee->getAttribute('no_rekening'));
    }

    public function test_attendance_and_payroll_models_map_legacy_keys_to_current_columns(): void
    {
        $attendance = new Attendance([
            'employee_id' => 7,
            'month_year' => '2026-07',
            'alpha' => 1,
            'permission' => 2,
            'leave' => 3,
            'present' => 20,
        ]);

        $payroll = new Payroll([
            'employee_id' => 7,
            'month_year' => '2026-07',
            'base_salary' => 5000000,
            'allowance' => 500000,
            'deduction' => 100000,
            'gross_salary' => 5400000,
        ]);

        $this->assertSame(7, $attendance->getAttribute('id_karyawan'));
        $this->assertSame('2026-07', $attendance->getAttribute('bulan_tahun'));
        $this->assertSame(1, $attendance->getAttribute('alpa'));
        $this->assertSame(2, $attendance->getAttribute('izin'));
        $this->assertSame(3, $attendance->getAttribute('cuti'));
        $this->assertSame(20, $attendance->getAttribute('hadir'));

        $this->assertSame(7, $payroll->getAttribute('id_karyawan'));
        $this->assertSame('2026-07', $payroll->getAttribute('bulan_tahun'));
        $this->assertSame(5000000, $payroll->getAttribute('gaji_pokok'));
        $this->assertSame(500000, $payroll->getAttribute('tunjangan'));
        $this->assertSame(100000, $payroll->getAttribute('potongan'));
        $this->assertSame(5400000, $payroll->getAttribute('gaji_bersih'));
    }
}
