<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Clear existing users first
DB::table('users')->truncate();

// Insert HR User
DB::table('users')->insert([
    'nama' => 'HR User',
    'email' => 'hr@example.com',
    'password' => Hash::make('password'),
    'role' => 'hr',
    'created_at' => now(),
    'updated_at' => now(),
]);

// Insert Finansial User
DB::table('users')->insert([
    'nama' => 'Finansial User',
    'email' => 'finansial@example.com',
    'password' => Hash::make('password'),
    'role' => 'finansial',
    'created_at' => now(),
    'updated_at' => now(),
]);

echo "Akun berhasil dibuat:\n";
echo "- HR: hr@example.com / password\n";
echo "- Finansial: finansial@example.com / password\n";

$users = DB::table('users')->get();
foreach ($users as $user) {
    echo $user->email . ' (' . $user->role . ")\n";
}
