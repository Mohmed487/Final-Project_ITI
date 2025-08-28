<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

// Update current user to employer role
if (Auth::check()) {
    $user = Auth::user();
    DB::table('users')->where('id', $user->id)->update(['role' => 'employer']);

    echo "تم تحديث صلاحيات المستخدم {$user->name} لتصبح: employer\n";
    echo "يمكنك الآن إضافة الوظائف!\n";
} else {
    echo "لا يوجد مستخدم مسجل دخول\n";
}
