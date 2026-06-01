<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DiagnoseStorage extends Command
{
    protected $signature = 'storage:diagnose';
    protected $description = 'Diagnose storage configuration and permissions';

    public function handle()
    {
        $this->info('=== Storage Diagnosis ===');
        $this->newLine();
        
        // Check symlink
        $publicStorage = public_path('storage');
        $isSymlink = is_link($publicStorage);
        $exists = is_dir($publicStorage) || is_link($publicStorage);
        
        $this->line("Public storage path: {$publicStorage}");
        $this->line("Public storage exists: " . ($exists ? '✓ YES' : '✗ NO'));
        $this->line("Is symlink: " . ($isSymlink ? '✓ YES' : '✗ NO'));
        
        if ($isSymlink) {
            $target = readlink($publicStorage);
            $this->line("Symlink target: {$target}");
            $targetExists = file_exists($target);
            $this->line("Target exists: " . ($targetExists ? '✓ YES' : '✗ NO'));
            
            if (!$targetExists) {
                $this->error("  ⚠ WARNING: Symlink target does not exist!");
            }
        }
        
        // Check permissions
        if ($exists) {
            $perms = substr(sprintf('%o', fileperms($publicStorage)), -4);
            $this->line("Public storage permissions: {$perms}");
            
            if ($perms !== '0755' && $perms !== '0775') {
                $this->warn("  ⚠ WARNING: Permissions should be 755 or 775");
            }
        }
        
        $this->newLine();
        
        // Check storage path
        $storagePath = storage_path('app/public');
        $this->line("Storage path: {$storagePath}");
        $storageExists = is_dir($storagePath);
        $this->line("Storage path exists: " . ($storageExists ? '✓ YES' : '✗ NO'));
        
        if ($storageExists) {
            $perms = substr(sprintf('%o', fileperms($storagePath)), -4);
            $this->line("Storage permissions: {$perms}");
            
            // Check parts directory
            $partsPath = $storagePath . '/parts';
            if (is_dir($partsPath)) {
                $this->line("Parts directory exists: ✓ YES");
                $partsPerms = substr(sprintf('%o', fileperms($partsPath)), -4);
                $this->line("Parts directory permissions: {$partsPerms}");
                
                // Count files
                $fileCount = count(glob($partsPath . '/*'));
                $this->line("Files in parts directory: {$fileCount}");
            } else {
                $this->warn("Parts directory does not exist");
            }
        }
        
        $this->newLine();
        
        // Test file write
        $this->line("Testing file write...");
        try {
            $testFile = 'test_' . time() . '.txt';
            $written = Storage::disk('public')->put($testFile, 'test content');
            
            if ($written) {
                $this->info("  ✓ Can write to storage");
                
                // Check where it was written
                $writtenPath = Storage::disk('public')->path($testFile);
                $this->line("  Written to: {$writtenPath}");
                
                // Clean up
                Storage::disk('public')->delete($testFile);
                $this->line("  ✓ Test file cleaned up");
            } else {
                $this->error("  ✗ Cannot write to storage");
            }
        } catch (\Exception $e) {
            $this->error("  ✗ Cannot write to storage: " . $e->getMessage());
        }
        
        $this->newLine();
        
        // Check PHP configuration
        $this->line("=== PHP Configuration ===");
        
        $openBasedir = ini_get('open_basedir');
        if ($openBasedir) {
            $this->line("open_basedir: {$openBasedir}");
            $this->warn("  ⚠ WARNING: open_basedir is restricted - may prevent symlink access");
        } else {
            $this->line("open_basedir: Not restricted");
        }
        
        $canSymlink = function_exists('symlink');
        $this->line("symlink() available: " . ($canSymlink ? '✓ YES' : '✗ NO'));
        
        if (!$canSymlink) {
            $this->error("  ⚠ WARNING: symlink() function is disabled - cannot create symlinks");
        }
        
        $this->newLine();
        
        // Check filesystem config
        $this->line("=== Laravel Configuration ===");
        $publicRoot = config('filesystems.disks.public.root');
        $this->line("Public disk root: {$publicRoot}");
        $this->line("Public disk URL: " . config('filesystems.disks.public.url'));
        
        $this->newLine();
        
        // Recommendations
        $this->info("=== Recommendations ===");
        
        if (!$exists) {
            $this->line("1. Run: php artisan storage:link");
        } elseif ($isSymlink && !file_exists(readlink($publicStorage))) {
            $this->line("1. Fix broken symlink: rm public/storage && php artisan storage:link");
        } elseif (!$isSymlink) {
            $this->line("1. public/storage is a directory (not symlink) - this is OK for shared hosting");
            $this->line("2. Consider using public storage if symlinks don't work");
        } else {
            $this->line("1. ✓ Storage configuration looks good!");
        }
        
        if (!$canSymlink) {
            $this->line("2. Use Solution B (Symlink-Free) - store files in public/storage directly");
        }
        
        if ($openBasedir) {
            $this->line("3. Check if open_basedir allows access to storage directory");
        }
        
        return 0;
    }
}
