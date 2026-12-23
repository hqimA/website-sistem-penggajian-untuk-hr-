<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class AttendanceDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_dashboard_shows_all_attendance_records(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);

        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_telp');
            $table->string('jabatan');
            $table->string('no_rekening');
            $table->string('status')->nullable();
            $table->timestamps();
        });

        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_karyawan')->constrained('karyawan')->cascadeOnDelete();
            $table->string('bulan_tahun');
            $table->integer('alpa')->default(0);
            $table->integer('izin')->default(0);
            $table->integer('cuti')->default(0);
            $table->integer('hadir')->default(0);
            $table->timestamps();
        });

        $employee = Employee::create([
            'name' => 'Budi',
            'phone' => '08123',
            'position' => 'Staff',
            'account_number' => '123',
            'status' => 'active',
        ]);

        Attendance::create([
            'employee_id' => $employee->id,
            'month_year' => '2026-07',
            'present' => 20,
            'alpha' => 1,
            'permission' => 1,
            'leave' => 0,
        ]);

        Attendance::create([
            'employee_id' => $employee->id,
            'month_year' => '2026-08',
            'present' => 25,
            'alpha' => 0,
            'permission' => 0,
            'leave' => 1,
        ]);

        $user = User::create([
            'name' => 'HR',
            'email' => 'hr@example.com',
            'password' => Hash::make('password'),
            'role' => 'hr',
        ]);

        $this->actingAs($user);

        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Data Absensi');
        $response->assertSee('2026-07');
        $response->assertSee('2026-08');
    }
}
