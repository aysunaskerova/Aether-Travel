<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$count = \Illuminate\Support\Facades\DB::select('SELECT COUNT(*) as c FROM destinations');
echo "Destinations: " . $count[0]->c . "\n";
$count2 = \Illuminate\Support\Facades\DB::select('SELECT COUNT(*) as c FROM guides');
echo "Guides: " . $count2[0]->c . "\n";
$count3 = \Illuminate\Support\Facades\DB::select('SELECT COUNT(*) as c FROM categories');
echo "Categories: " . $count3[0]->c . "\n";
$count4 = \Illuminate\Support\Facades\DB::select('SELECT COUNT(*) as c FROM packages');
echo "Packages: " . $count4[0]->c . "\n";
echo "ALL OK!\n";