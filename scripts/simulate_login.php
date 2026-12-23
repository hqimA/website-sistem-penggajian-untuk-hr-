<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;

$credentials = ['email' => 'finansial@projekserkom.test', 'password' => 'password'];
$role = 'finansial';

$attempt = Auth::attempt($credentials);
$user = Auth::user();

if ($attempt) {
    $matches = $user->role === $role;
    echo json_encode(['attempt'=>true, 'role'=> $user->role, 'matches'=>$matches]);
} else {
    echo json_encode(['attempt'=>false]);
}
