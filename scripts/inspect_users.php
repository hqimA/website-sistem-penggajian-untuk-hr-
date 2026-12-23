<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = Illuminate\Support\Facades\DB::table('users')
    ->whereIn('email', ['hr@example.com', 'finansial@example.com'])
    ->get(['email', 'nama', 'role']);

foreach ($users as $user) {
    echo $user->email . ' | ' . $user->nama . ' | ' . $user->role . PHP_EOL;
}
