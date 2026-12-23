<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'employee_id',
        'month_year',
        'alpha',
        'permission',
        'leave',
        'present',
    ];

    public function getAttribute($key)
    {
        $aliases = [
            'employee_id' => 'id_karyawan',
            'month_year' => 'bulan_tahun',
            'alpha' => 'alpa',
            'permission' => 'izin',
            'leave' => 'cuti',
            'present' => 'hadir',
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
            'alpha' => 'alpa',
            'permission' => 'izin',
            'leave' => 'cuti',
            'present' => 'hadir',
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
