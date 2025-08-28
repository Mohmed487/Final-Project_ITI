<?php

// Debug authentication status
echo "=== Job Board Authentication Debug ===\n";

// Load Laravel bootstrap
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;

echo "Users in database:\n";
$users = User::all();
foreach ($users as $user) {
    echo "- ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role}\n";
}

echo "\nTo access /jobs/create, you need to:\n";
echo "1. Register/Login as an employer\n";
echo "2. Go to http://127.0.0.1:8000/login\n";
echo "3. Use employer credentials:\n";
echo "   Email: employer1@company.com\n";
echo "   Password: password123\n";
echo "\nOr register a new employer account at:\n";
echo "http://127.0.0.1:8000/register\n";
echo "And select 'employer' as role\n";
