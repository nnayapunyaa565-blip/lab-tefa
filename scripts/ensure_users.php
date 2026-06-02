<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$users = [
    ['name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => Hash::make('password')],
    ['name' => 'Siswa One', 'email' => 'siswa1@gmail.com', 'password' => Hash::make('password')],
    ['name' => 'Siswa Two', 'email' => 'siswa2@gmail.com', 'password' => Hash::make('password')],
];

foreach ($users as $u) {
    $user = User::updateOrCreate(['email' => $u['email']], $u);
    echo "ensured: {$user->email}\n";
}
