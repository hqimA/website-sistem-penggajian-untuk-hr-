<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = App\Models\User::whereIn('email', ['hr@example.com', 'finansial@example.com'])
    ->get(['email', 'name', 'role']);

foreach ($users as $user) {
    echo $user->email . ' | ' . $user->name . ' | ' . $user->role . PHP_EOL;
}
