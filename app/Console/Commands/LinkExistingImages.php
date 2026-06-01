<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Part;
use App\Models\PartImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LinkExistingImages extends Command
{
    protected $signature = 'images:link-existing 
                            {--dry-run : Show what would be linked without actually linking}
                            {--force : Link even if part already has images}
                            {--part-number= : Link images for specific part number only}';
    
    protected $description = 'Link existing image files in public/storage/parts/ to their corresponding parts by matching part_number';

    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');
        $specificPart = $this->option('part-number');
        
        if ($dryRun) {
            $this->warn('DRY RUN MODE - No database changes will be made');
            $this->newLine();
        }
        
        $this->info('Scanning for existing image files...');
        $this->newLine();
        
        // Check both public/storage/parts and storage/app/public/parts
        $searchPaths = [
            public_path('storage/parts'),
            storage_path('app/public/parts'),
        ];
        
        $imageFiles = [];
        $extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        foreach ($searchPaths as $basePath) {
            if (!is_dir($basePath)) {
                $this->line("Directory does not exist: {$basePath}");
                continue;
            }
            
            $this->line("Scanning: {$basePath}");
            
            // Get all image files
            foreach ($extensions as $ext) {
                $pattern = $basePath . '/*.' . $ext;
                $files = glob($pattern);
                
                foreach ($files as $file) {
                    $filename = basename($file);
                    $imageFiles[$filename] = [
                        'path' => $file,
                        'relative_path' => 'parts/' . $filename,
                        'base_path' => $basePath,
                    ];
                }
            }
        }
        
        if (empty($imageFiles)) {
            $this->warn('No image files found in storage directories.');
            return 0;
        }
        
        $this->info('Found ' . count($imageFiles) . ' image file(s)');
        $this->newLine();
        
        // Process each file
        $linked = 0;
        $skipped = 0;
        $notFound = 0;
        $errors = 0;
        
        foreach ($imageFiles as $filename => $fileInfo) {
            // Extract part_number from filename (remove extension)
            $partNumber = pathinfo($filename, PATHINFO_FILENAME);
            
            // Skip if specific part number requested and doesn't match
            if ($specificPart && $partNumber !== $specificPart) {
                continue;
            }
            
            // Find part by part_number
            $part = Part::where('part_number', $partNumber)->first();
            
            if (!$part) {
                $this->warn("  Part not found: {$partNumber} (file: {$filename})");
                $notFound++;
                continue;
            }
            
            // Check if part already has images
            $hasImages = $part->partImages()->count() > 0;
            $hasSourceLink = !empty($part->source_link);
            
            if ($hasImages || $hasSourceLink) {
                if (!$force) {
                    $this->line("  Skipped: {$partNumber} (already has image)");
                    $skipped++;
                    continue;
                } else {
                    $this->warn("  Force linking: {$partNumber} (will add to existing images)");
                }
            }
            
            // Verify file exists
            if (!file_exists($fileInfo['path'])) {
                $this->error("  File not found: {$fileInfo['path']}");
                $errors++;
                continue;
            }
            
            if ($dryRun) {
                $this->info("  Would link: {$filename} → Part #{$part->id} ({$partNumber})");
                $linked++;
            } else {
                try {
                    // Create PartImage record
                    // Path should be stored as: parts/filename.jpg (without /storage prefix)
                    $relativePath = $fileInfo['relative_path'];
                    
                    // Check if PartImage already exists for this path
                    $existingImage = PartImage::where('part_id', $part->id)
                        ->where('path', $relativePath)
                        ->first();
                    
                    if ($existingImage) {
                        $this->line("  Already linked: {$filename} → Part #{$part->id} ({$partNumber})");
                        $skipped++;
                        continue;
                    }
                    
                    // Get the lowest sort_order to add as primary
                    $minSortOrder = $part->partImages()->min('sort_order') ?? 0;
                    $newSortOrder = $minSortOrder - 1; // Make it primary (lower number = higher priority)
                    
                    PartImage::create([
                        'part_id' => $part->id,
                        'path' => $relativePath, // e.g., "parts/COC-00001-A.jpg"
                        'disk' => 'public',
                        'uploaded_by' => null, // System migration
                        'sort_order' => $newSortOrder,
                    ]);
                    
                    $this->info("  ✓ Linked: {$filename} → Part #{$part->id} ({$partNumber})");
                    $linked++;
                } catch (\Exception $e) {
                    $this->error("  ✗ Failed to link {$filename}: " . $e->getMessage());
                    $errors++;
                }
            }
        }
        
        $this->newLine();
        $this->info('=== Summary ===');
        $this->line("Linked: {$linked}");
        $this->line("Skipped: {$skipped}");
        if ($notFound > 0) {
            $this->warn("Parts not found: {$notFound}");
        }
        if ($errors > 0) {
            $this->error("Errors: {$errors}");
        }
        
        if ($dryRun) {
            $this->newLine();
            $this->warn('This was a dry run. Run without --dry-run to actually link images.');
            $this->line('Use --force to link even if part already has images.');
            $this->line('Use --part-number=PART123 to link specific part only.');
        } else {
            $this->newLine();
            $this->info('Migration complete!');
            $this->line('All linked images will now appear via primary_image_url.');
        }
        
        return 0;
    }
}
