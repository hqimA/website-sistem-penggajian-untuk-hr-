<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Hash;

$user = App\Models\User::where('email', 'finansial@projekserkom.test')->first();
if (!$user) { echo "user not found\n"; exit; }
$ok = Hash::check('password', $user->password);
echo json_encode(['email'=>$user->email,'role'=>$user->role,'password_matches'=>$ok]);
