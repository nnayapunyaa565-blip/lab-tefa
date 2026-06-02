<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = app('db')->table('users')->get();
foreach ($users as $u) {
    echo "id: {$u->id} | name: {$u->name} | email: {$u->email} | password_hash: {$u->password}\n";
}
if (count($users)===0) echo "(no users)\n";
