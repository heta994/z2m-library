<?php

/**
 * Get the root path for public storage
 * Auto-detects: symlink-based (storage/app/public) or public-based (public/storage)
 */
if (!function_exists('getPublicStorageRoot')) {
    function getPublicStorageRoot() {
        // Check if STORAGE_TYPE is explicitly set in .env
        $storageType = env('STORAGE_TYPE');
        
        if ($storageType === 'public') {
            // Force public storage (symlink-free)
            return public_path('storage');
        }
        
        if ($storageType === 'symlink') {
            // Force symlink-based storage
            return storage_path('app/public');
        }
        
        // Auto-detect: Check if public/storage exists and is NOT a symlink
        $publicStorage = public_path('storage');
        
        if (is_dir($publicStorage) && !is_link($publicStorage)) {
            // Directory exists and is NOT a symlink - use public storage (symlink-free mode)
            return $publicStorage;
        }
        
        // Default: use storage/app/public (symlink-based)
        return storage_path('app/public');
    }
}

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => false,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => getPublicStorageRoot(),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
