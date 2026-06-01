<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Part;
use App\Models\PartVendor;
use Illuminate\Support\Facades\Schema;

// 1. Check Schema again (sanity check)
echo "Checking 'part_vendors' columns:\n";
print_r(Schema::getColumnListing('part_vendors'));

// 2. Check Part
$part = Part::where('part_number', 'MMC-00004-A')->first();
if (!$part) {
    echo "\nPart MMC-00004-A NOT FOUND.\n";
    exit;
}
echo "\nPart Found: ID {$part->id}, Name: {$part->name}\n";

// 3. Check Vendors
$vendors = PartVendor::where('part_id', $part->id)->get();
echo "Found " . $vendors->count() . " vendor listings:\n";

foreach ($vendors as $v) {
    // Load vendor name relation
    $vendorName = $v->vendor ? $v->vendor->name : 'Unknown Vendor';
    echo " - ID: {$v->id}, Vendor: $vendorName ({$v->vendor_id}), VPN: '{$v->vendor_part_number}', Status: {$v->status}, IsActive: {$v->is_active}, Stock: {$v->stock}\n";
}
