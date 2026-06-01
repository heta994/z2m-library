<?php

use App\Models\Part;

$part = Part::where('part_number', 'EDM-00009-A')->first();

if ($part) {
    echo "Part details:\n";
    echo "ID: " . $part->id . "\n";
    echo "Part Number: " . $part->part_number . "\n";
    echo "Category ID: " . $part->category_id . "\n";
    echo "Subcategory ID: " . $part->subcategory_id . "\n";
    
    if ($part->subcategory) {
        echo "Subcategory Name: " . $part->subcategory->name . "\n";
        echo "Subcategory Long Name: " . $part->subcategory->long_name . "\n";
    } else {
        echo "Subcategory relation is null.\n";
    }
} else {
    echo "Part 'EDM-00009-A' not found.\n";
}
