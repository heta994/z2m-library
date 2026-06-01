<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MapPartImagesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'parts:map-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Maps legacy images in storage/parts/ to the database image_path column.';

    public function handle()
    {
        $this->info('Starting Part Image Mapping...');
        
        $directory = 'parts';
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        
        if (!$disk->exists($directory)) {
            $this->error("Directory public/storage/{$directory} does not exist.");
            return 1;
        }

        $files = $disk->files($directory);
        $this->info('Found ' . count($files) . ' files in storage/parts');

        $updatedCount = 0;
        $skippedCount = 0;
        $alreadyMappedCount = 0;
        $matchedButExistingCount = 0;

        foreach ($files as $filePath) {
            $filename = basename($filePath);
            $partNumber = pathinfo($filename, PATHINFO_FILENAME);
            
            // Find the part matching this part number
            $part = \App\Models\Part::where('part_number', $partNumber)->first();
            
            if (!$part) {
                $skippedCount++;
                continue;
            }

            // Check if image_path is already set
            if (!empty($part->image_path)) {
                $alreadyMappedCount++;
                continue;
            }

            // Non-destructive: Check if it already has other image sources
            // The user said: "Updates image_path ONLY if: image_path is NULL or empty"
            $part->image_path = $filePath; // e.g. 'parts/COC-00001-A.jpg'
            $part->save();
            
            $this->line("Linked: {$partNumber} -> {$filePath}");
            $updatedCount++;
        }

        $this->info("----------------------------------");
        $this->info("Mapping Complete!");
        $this->info("Updated: {$updatedCount}");
        $this->info("Matched but already has image_path: {$alreadyMappedCount}");
        $this->info("Files with no matching part: {$skippedCount}");
        
        return 0;
    }
}
