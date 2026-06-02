<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Hash;

$db = app('db');
$email = 'nnala@gmail.com';
$name = 'nnala';
$pass = 'password 123';
$exists = $db->table('users')->where('email', $email)->exists();
if ($exists) {
    $db->table('users')->where('email', $email)->update([
        'name' => $name,
        'password' => Hash::make($pass),
        'updated_at' => now(),
    ]);
    echo "Updated existing user: $email\n";
} else {
    $db->table('users')->insert([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($pass),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Created user: $email\n";
}
