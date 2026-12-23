<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'name',
        'phone',
        'position',
        'account_number',
        'status',
    ];

    public function getAttribute($key)
    {
        $aliases = [
            'name' => 'nama',
            'phone' => 'no_telp',
            'position' => 'jabatan',
            'account_number' => 'no_rekening',
        ];

        if (array_key_exists($key, $aliases)) {
            $key = $aliases[$key];
        }

        return parent::getAttribute($key);
    }

    public function setAttribute($key, $value)
    {
        $aliases = [
            'name' => 'nama',
            'phone' => 'no_telp',
            'position' => 'jabatan',
            'account_number' => 'no_rekening',
        ];

        if (array_key_exists($key, $aliases)) {
            $key = $aliases[$key];
        }

        return parent::setAttribute($key, $value);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'id_karyawan');
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class, 'id_karyawan');
    }
}
