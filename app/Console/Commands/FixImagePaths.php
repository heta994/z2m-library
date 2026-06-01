<?php

namespace App\Console\Commands;

use App\Models\PartImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class FixImagePaths extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:fix-paths {--dry-run : Show what would be fixed without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix corrupted or incomplete image paths in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->info('DRY RUN MODE - No changes will be made');
        }
        
        $images = PartImage::all();
        $fixed = 0;
        $notFound = 0;
        $alreadyCorrect = 0;
        
        $this->info("Checking {$images->count()} images...");
        $this->newLine();
        
        foreach ($images as $image) {
            $originalPath = $image->path;
            $fixedPath = $this->fixPath($originalPath);
            
            if ($fixedPath !== $originalPath) {
                // Check if the fixed path file exists
                $fullPath = storage_path('app/public/' . ltrim($fixedPath, '/'));
                $originalFullPath = storage_path('app/public/' . ltrim($originalPath, '/'));
                
                // Try to find the file with the fixed path
                if (file_exists($fullPath)) {
                    if (!$dryRun) {
                        $image->path = $fixedPath;
                        $image->save();
                    }
                    $this->line("✓ Fixed: {$originalPath} → {$fixedPath}");
                    $fixed++;
                } elseif (file_exists($originalFullPath)) {
                    $this->line("⚠ File exists with original path: {$originalPath}");
                    $alreadyCorrect++;
                } else {
                    // Try to find the file by searching
                    $found = $this->findImageFile($originalPath);
                    if ($found) {
                        if (!$dryRun) {
                            $image->path = $found;
                            $image->save();
                        }
                        $this->line("✓ Found and fixed: {$originalPath} → {$found}");
                        $fixed++;
                    } else {
                        $this->error("✗ File not found: {$originalPath} (tried: {$fixedPath})");
                        $notFound++;
                    }
                }
            } else {
                // Path is already correct, check if file exists
                $fullPath = storage_path('app/public/' . ltrim($originalPath, '/'));
                if (file_exists($fullPath)) {
                    $alreadyCorrect++;
                } else {
                    $this->warn("⚠ Path correct but file missing: {$originalPath}");
                    $notFound++;
                }
            }
        }
        
        $this->newLine();
        $this->info("Summary:");
        $this->line("  Fixed: {$fixed}");
        $this->line("  Already correct: {$alreadyCorrect}");
        $this->line("  Not found: {$notFound}");
        
        if ($dryRun && $fixed > 0) {
            $this->newLine();
            $this->info("Run without --dry-run to apply these fixes");
        }
        
        return 0;
    }
    
    /**
     * Fix a corrupted path
     */
    private function fixPath(string $path): string
    {
        if (empty($path)) {
            return $path;
        }
        
        $cleanPath = trim($path, '/');
        
        // If path already starts with 'parts/images/', it's correct
        if (strpos($cleanPath, 'parts/images/') === 0) {
            return $cleanPath;
        }
        
        // Fix paths that start with 'ts/images/' or 's/images/' (truncated)
        if (preg_match('/^(t?s\/)?images\//', $cleanPath)) {
            return 'parts/' . preg_replace('/^(t?s\/)?images\//', 'images/', $cleanPath);
        }
        
        // Fix paths that start with just 'images/'
        if (strpos($cleanPath, 'images/') === 0) {
            return 'parts/' . $cleanPath;
        }
        
        // Fix paths that start with 'parts/' but not 'parts/images/'
        if (strpos($cleanPath, 'parts/') === 0 && strpos($cleanPath, 'parts/images/') !== 0) {
            return str_replace('parts/', 'parts/images/', $cleanPath);
        }
        
        return $cleanPath;
    }
    
    /**
     * Try to find the image file by searching common locations
     */
    private function findImageFile(string $path): ?string
    {
        $baseName = basename($path);
        $searchPaths = [
            'parts/images/' . $baseName,
            'parts/images/' . $path,
            'images/' . $baseName,
        ];
        
        foreach ($searchPaths as $searchPath) {
            $fullPath = storage_path('app/public/' . ltrim($searchPath, '/'));
            if (file_exists($fullPath)) {
                return $searchPath;
            }
        }
        
        return null;
    }
}
