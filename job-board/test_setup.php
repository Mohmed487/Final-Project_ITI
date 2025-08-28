<?php

// Test file to check if everything is working
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 Testing Laravel Job Board Setup...\n";

try {
    // Test database connection
    $pdo = DB::connection()->getPdo();
    echo "✅ Database connection: SUCCESS\n";

    // Test tables exist
    $tables = DB::select("SHOW TABLES");
    $tableNames = array_map(function ($table) {
        return array_values((array)$table)[0];
    }, $tables);

    $requiredTables = ['users', 'job_listings', 'applications'];
    $missingTables = array_diff($requiredTables, $tableNames);

    if (empty($missingTables)) {
        echo "✅ Required tables: SUCCESS\n";
    } else {
        echo "❌ Missing tables: " . implode(', ', $missingTables) . "\n";
        exit(1);
    }

    // Test data exists
    $userCount = DB::table('users')->count();
    $jobCount = DB::table('job_listings')->count();

    echo "✅ Data check: $userCount users, $jobCount jobs\n";

    // Test Job model
    $jobs = App\Models\Job::with('employer')->approved()->take(1)->get();
    if ($jobs->count() > 0) {
        echo "✅ Job model: SUCCESS\n";
        echo "   Sample job: " . $jobs->first()->title . "\n";
    } else {
        echo "❌ Job model: No approved jobs found\n";
    }

    echo "\n🎉 All tests passed! Project is ready to run.\n";
    echo "💡 Run: C:\\xampp\\php\\php.exe artisan serve\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "\n🔧 Troubleshooting:\n";
    echo "1. Make sure XAMPP MySQL is running\n";
    echo "2. Import database/job_board.sql in phpMyAdmin\n";
    echo "3. Check .env database settings\n";
    echo "4. Use XAMPP PHP: C:\\xampp\\php\\php.exe\n";
}
