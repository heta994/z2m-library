<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$partNumber = 'EMX-001-A';
$part = App\Models\Part::where('part_number', $partNumber)->with('partImages')->first();

if (!$part) {
    echo "Part $partNumber not found\n";
    exit;
}

echo "Part ID: " . $part->id . "\n";
echo "Part Number: " . $part->part_number . "\n";

foreach ($part->partImages as $img) {
    echo "Image ID: " . $img->id . "\n";
    echo "Path: " . $img->path . "\n";
    echo "URL: " . $img->url . "\n";
    echo "Generated URL: " . $img->image_url . "\n";
    echo "-------------------\n";
}
