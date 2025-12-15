<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = $argv[1] ?? 'test@example.com';

$user = \App\Models\User::where('email', $email)->first();
if (!$user) {
    echo "User with email {$email} not found\n";
    exit(1);
}

echo "id: " . $user->id . "\n";
echo "email: " . $user->email . "\n";
echo "password_hash: " . $user->password . "\n";
echo "created_at: " . $user->created_at . "\n";
