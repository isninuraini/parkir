<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Parkir;

$updated = Parkir::where('status', 'Melewati Batas')
    ->whereNotNull('keterangan')
    ->where('keterangan', '<>', '')
    ->update(['status_cap' => 'terdaftar']);

echo "Updated rows: $updated\n";
