<?php

use App\Models\Task;
use Illuminate\Support\Facades\Schema;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Cleaning Task Statuses...\n";

if (Schema::hasColumn('tasks', 'status')) {
    $count = Task::whereNull('status')->update(['status' => 'pending']);
    echo "Updated $count tasks to 'pending'.\n";
} else {
    echo "Status column does not exist.\n";
}

echo "Done.\n";
