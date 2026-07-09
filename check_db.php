<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$tables = Schema::getTables();
$schema = [];

foreach ($tables as $tableInfo) {
    $table = $tableInfo['name'];
    if (in_array($table, ['migrations', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'])) continue;
    $columns = Schema::getColumnListing($table);
    $schema[$table] = $columns;
}

echo json_encode($schema, JSON_PRETTY_PRINT);
