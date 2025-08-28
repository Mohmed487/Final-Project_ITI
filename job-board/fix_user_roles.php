<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Get all users
$users = DB::table('users')->select('id', 'name', 'email', 'role')->get();
echo "جميع المستخدمين في النظام:" . PHP_EOL;
foreach ($users as $user) {
    echo "ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role}" . PHP_EOL;
}

// Update first user to employer if no employer exists
$employerExists = DB::table('users')->where('role', 'employer')->exists();
if (!$employerExists && $users->count() > 0) {
    $firstUser = $users->first();
    DB::table('users')->where('id', $firstUser->id)->update(['role' => 'employer']);
    echo PHP_EOL . "تم تحديث صلاحيات المستخدم {$firstUser->name} ليصبح employer" . PHP_EOL;

    // Show updated users
    echo PHP_EOL . "المستخدمين بعد التحديث:" . PHP_EOL;
    $users = DB::table('users')->select('id', 'name', 'email', 'role')->get();
    foreach ($users as $user) {
        echo "ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role}" . PHP_EOL;
    }
}
