<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::find(33);
if (!$user) {
    echo "User with id 33 not found\n";
    exit(1);
}

echo "id: " . $user->id . "\n";
echo "email: " . $user->email . "\n";
echo "password_hash: " . $user->password . "\n";
echo "created_at: " . $user->created_at . "\n";
