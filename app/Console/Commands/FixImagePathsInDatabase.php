<?php

namespace App\Console\Commands;

use App\Models\PartImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class FixImagePathsInDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:fix-database-paths';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix malformed image paths in database (rts/images/... and incomplete extensions)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Scanning for malformed image paths in database...');
        
        $images = PartImage::all();
        $fixed = 0;
        $skipped = 0;
        $notFound = 0;
        
        foreach ($images as $image) {
            $originalPath = $image->path;
            $fixedPath = $this->fixPath($originalPath);
            
            // Check if file exists with the fixed path
            $fileExists = false;
            if ($fixedPath) {
                $disk = $image->disk ?? 'public';
                $fileExists = Storage::disk($disk)->exists($fixedPath);
                
                // If not found, try to find the actual file
                if (!$fileExists) {
                    $fileExists = $this->findActualFile($fixedPath, $disk);
                    if ($fileExists) {
                        $fixedPath = $fileExists;
                        $fileExists = true;
                    }
                }
            }
            
            if ($originalPath !== $fixedPath) {
                $this->line("Fixing: {$originalPath}");
                $this->line("  -> {$fixedPath}");
                
                if ($fileExists) {
                    $image->path = $fixedPath;
                    $image->save();
                    $this->info("  ✓ Fixed and file exists");
                    $fixed++;
                } else {
                    $this->warn("  ⚠ Fixed path but file not found - updating anyway");
                    $image->path = $fixedPath;
                    $image->save();
                    $fixed++;
                    $notFound++;
                }
            } else {
                $skipped++;
            }
        }
        
        $this->info("\nSummary:");
        $this->info("  Fixed: {$fixed} paths");
        $this->info("  Skipped: {$skipped} paths");
        if ($notFound > 0) {
            $this->warn("  Files not found: {$notFound} (paths fixed but files may need to be re-uploaded)");
        }
        
        return Command::SUCCESS;
    }
    
    /**
     * Fix a malformed path
     */
    private function fixPath($path)
    {
        if (!$path) {
            return $path;
        }
        
        $fixed = trim($path, '/');
        
        // Fix :s/ prefix
        if (strpos($fixed, ':s/') === 0) {
            $fixed = substr($fixed, 3);
        }
        
        // Fix :s prefix (without trailing slash)
        if (strpos($fixed, ':s') === 0 && strlen($fixed) > 2 && $fixed[2] !== '/') {
            $fixed = substr($fixed, 2);
        }
        
        // Fix paths that are missing "pa" from "parts" (rts/images/... -> parts/images/...)
        if (strpos($fixed, 'rts/images/') === 0) {
            $fixed = 'parts/images/' . substr($fixed, 11); // Fix rts/images/ to parts/images/
        } elseif (strpos($fixed, 'rts/files/') === 0) {
            $fixed = 'parts/files/' . substr($fixed, 10); // Fix rts/files/ to parts/files/
        }
        
        // Ensure it starts with parts/images/ or parts/files/
        if (strpos($fixed, 'parts/') !== 0) {
            if (strpos($fixed, 'images/') === 0) {
                $fixed = 'parts/' . $fixed;
            } elseif (strpos($fixed, 'files/') === 0) {
                $fixed = 'parts/' . $fixed;
            } elseif (preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $fixed)) {
                // If it's just a filename, add parts/images/ prefix
                $fixed = 'parts/images/' . $fixed;
            }
        }
        
        // Fix extension issues (.w -> .webp, .j -> .jpg)
        if (preg_match('/\.w$/', $fixed)) {
            $fixed = preg_replace('/\.w$/', '.webp', $fixed);
        } elseif (preg_match('/\.j$/', $fixed)) {
            // Default to .jpg, but the findActualFile method will try to find the correct one
            $fixed = preg_replace('/\.j$/', '.jpg', $fixed);
        }
        
        return $fixed;
    }
    
    /**
     * Try to find the actual file with different extensions
     */
    private function findActualFile($path, $disk)
    {
        $pathInfo = pathinfo($path);
        if (!isset($pathInfo['filename'])) {
            return false;
        }
        
        $basePath = $pathInfo['dirname'] . '/' . $pathInfo['filename'];
        $extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        foreach ($extensions as $ext) {
            $tryPath = $basePath . '.' . $ext;
            if (Storage::disk($disk)->exists($tryPath)) {
                return $tryPath;
            }
        }
        
        return false;
    }
}
