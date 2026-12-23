<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $table = 'penggajian';

    protected $fillable = [
        'employee_id',
        'month_year',
        'base_salary',
        'allowance',
        'deduction',
        'gross_salary',
        'status',
    ];

    public function getAttribute($key)
    {
        $aliases = [
            'employee_id' => 'id_karyawan',
            'month_year' => 'bulan_tahun',
            'base_salary' => 'gaji_pokok',
            'allowance' => 'tunjangan',
            'deduction' => 'potongan',
            'gross_salary' => 'gaji_bersih',
        ];

        if (array_key_exists($key, $aliases)) {
            $key = $aliases[$key];
        }

        return parent::getAttribute($key);
    }

    public function setAttribute($key, $value)
    {
        $aliases = [
            'employee_id' => 'id_karyawan',
            'month_year' => 'bulan_tahun',
            'base_salary' => 'gaji_pokok',
            'allowance' => 'tunjangan',
            'deduction' => 'potongan',
            'gross_salary' => 'gaji_bersih',
        ];

        if (array_key_exists($key, $aliases)) {
            $key = $aliases[$key];
        }

        return parent::setAttribute($key, $value);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'id_karyawan', 'id');
    }
}
