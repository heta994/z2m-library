<?php
use App\Models\Part;
use App\Models\PartVendor;
use App\Models\User;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$publishedCount = Part::where('status', 'published')->count();
$pendingCount = Part::where('status', 'pending')->count();
echo "Total Published in Library: $publishedCount\n";
echo "Total Pending in Library: $pendingCount\n";

$user = User::where('name', 'like', '%Amazon%')->first();
if ($user) {
    echo "User: " . $user->name . " (ID: " . $user->id . ", Vendor ID: " . $user->vendor_id . ")\n";
    
    $listedQuery = PartVendor::where('submitted_by', $user->id);
    if ($user->vendor_id) {
        $listedQuery->orWhere('vendor_id', $user->vendor_id);
    }
    
    $listedIds = $listedQuery->pluck('part_id')->filter()->unique()->toArray();
    echo "Listed Part IDs: " . implode(', ', $listedIds) . " (Count: " . count($listedIds) . ")\n";
    
    foreach ($listedIds as $id) {
        $p = Part::find($id);
        if ($p) {
            echo " - Part ID $id Status: " . $p->status . " (" . $p->part_number . ")\n";
        } else {
            echo " - Part ID $id NOT FOUND in Parts table\n";
        }
    }
    
    $available = Part::where('status', 'published')
        ->whereNotIn('id', $listedIds)
        ->count();
        
    echo "Available to List (Published - Listed): $available\n";
    
    $totalExist = Part::count();
    echo "Total Parts in Table: $totalExist\n";
}
