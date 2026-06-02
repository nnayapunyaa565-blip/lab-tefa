<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Hash;

$db = app('db');
$penggunas = $db->table('penggunas')->get();
$created = 0;
foreach ($penggunas as $p) {
    $email = strtolower(preg_replace('/[^a-z0-9]+/','', $p->nama)) . '@example.com';
    $exists = $db->table('users')->where('email', $email)->exists();
    if (!$exists) {
        $db->table('users')->insert([
            'name' => $p->nama,
            'email' => $email,
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $created++;
    }
}
echo "Created: $created users\n";
