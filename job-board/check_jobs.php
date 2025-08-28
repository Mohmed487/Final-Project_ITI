<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Total jobs: " . \App\Models\Job::count() . PHP_EOL;
echo "Approved jobs: " . \App\Models\Job::approved()->count() . PHP_EOL;
echo "Active jobs: " . \App\Models\Job::approved()->active()->count() . PHP_EOL;

$jobs = \App\Models\Job::take(3)->get();
foreach ($jobs as $job) {
    echo "Job ID: " . $job->id . ", Title: " . $job->title . ", Status: " . $job->status . PHP_EOL;
}
