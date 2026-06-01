<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\PartImage;
use App\Models\PartFile;

class MigrateToPublicStorage extends Command
{
    protected $signature = 'storage:migrate-to-public {--dry-run : Show what would be migrated without actually migrating}';
    protected $description = 'Migrate storage files to public directory (symlink-free solution)';

    public function handle()
    {
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->warn('DRY RUN MODE - No files will be moved');
            $this->newLine();
        }
        
        $this->info('Migrating storage files to public directory...');
        $this->newLine();

        // Create public/storage/parts directories
        $publicPartsPath = public_path('storage/parts');
        $publicPartsImagesPath = public_path('storage/parts/images');
        $publicPartsFilesPath = public_path('storage/parts/files');
        
        if (!$dryRun) {
            if (!is_dir($publicPartsPath)) {
                mkdir($publicPartsPath, 0755, true);
                $this->info("Created: {$publicPartsPath}");
            }
            
            if (!is_dir($publicPartsImagesPath)) {
                mkdir($publicPartsImagesPath, 0755, true);
                $this->info("Created: {$publicPartsImagesPath}");
            }
            
            if (!is_dir($publicPartsFilesPath)) {
                mkdir($publicPartsFilesPath, 0755, true);
                $this->info("Created: {$publicPartsFilesPath}");
            }
        }

        // Migrate PartImage files
        $this->line('Migrating PartImage files...');
        $images = PartImage::whereNotNull('path')->get();
        $migratedImages = 0;
        $skippedImages = 0;
        $errorImages = 0;
        
        foreach ($images as $image) {
            $oldPath = storage_path('app/public/' . $image->path);
            $newPath = public_path('storage/' . $image->path);
            
            if (!file_exists($oldPath)) {
                $this->warn("  Skipped (not found): {$image->path}");
                $skippedImages++;
                continue;
            }
            
            if (file_exists($newPath)) {
                $this->line("  Already exists: {$image->path}");
                $skippedImages++;
                continue;
            }
            
            if ($dryRun) {
                $this->line("  Would migrate: {$image->path}");
                $migratedImages++;
            } else {
                $dir = dirname($newPath);
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                
                if (copy($oldPath, $newPath)) {
                    $this->line("  Migrated: {$image->path}");
                    $migratedImages++;
                } else {
                    $this->error("  Failed: {$image->path}");
                    $errorImages++;
                }
            }
        }

        $this->newLine();
        
        // Migrate PartFile files
        $this->line('Migrating PartFile files...');
        $files = PartFile::whereNotNull('path')->get();
        $migratedFiles = 0;
        $skippedFiles = 0;
        $errorFiles = 0;
        
        foreach ($files as $file) {
            $oldPath = storage_path('app/public/' . $file->path);
            $newPath = public_path('storage/' . $file->path);
            
            if (!file_exists($oldPath)) {
                $this->warn("  Skipped (not found): {$file->path}");
                $skippedFiles++;
                continue;
            }
            
            if (file_exists($newPath)) {
                $this->line("  Already exists: {$file->path}");
                $skippedFiles++;
                continue;
            }
            
            if ($dryRun) {
                $this->line("  Would migrate: {$file->path}");
                $migratedFiles++;
            } else {
                $dir = dirname($newPath);
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                
                if (copy($oldPath, $newPath)) {
                    $this->line("  Migrated: {$file->path}");
                    $migratedFiles++;
                } else {
                    $this->error("  Failed: {$file->path}");
                    $errorFiles++;
                }
            }
        }

        $this->newLine();
        $this->info('=== Migration Summary ===');
        $this->line("Images migrated: {$migratedImages}");
        $this->line("Images skipped: {$skippedImages}");
        if ($errorImages > 0) {
            $this->error("Images failed: {$errorImages}");
        }
        $this->line("Files migrated: {$migratedFiles}");
        $this->line("Files skipped: {$skippedFiles}");
        if ($errorFiles > 0) {
            $this->error("Files failed: {$errorFiles}");
        }
        
        if ($dryRun) {
            $this->newLine();
            $this->warn('This was a dry run. Run without --dry-run to actually migrate files.');
        } else {
            $this->newLine();
            $this->info('Migration complete!');
            $this->line('Next steps:');
            $this->line('1. Update config/filesystems.php to use public storage');
            $this->line('2. Test image upload and display');
            $this->line('3. Verify old files can be deleted from storage/app/public');
        }
        
        return 0;
    }
}
