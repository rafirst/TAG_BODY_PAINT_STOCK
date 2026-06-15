<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== RETURNS TABLE STRUCTURE ===\n";
$columns = DB::select('DESCRIBE returns');
foreach ($columns as $col) {
    echo $col->Field." ({$col->Type})\n";
}

echo "\n=== FOREIGN KEYS ===\n";
$fks = DB::select("
    SELECT CONSTRAINT_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
    WHERE TABLE_NAME = 'returns' AND REFERENCED_TABLE_NAME IS NOT NULL
");
foreach ($fks as $fk) {
    echo "{$fk->CONSTRAINT_NAME}: {$fk->COLUMN_NAME} -> {$fk->REFERENCED_TABLE_NAME}\n";
}
