<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\Filesystem;
use Masbug\Flysystem\GoogleDriveAdapter;
use Google_Client;
use Google_Service_Drive;

class GoogleDriveServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Storage::extend('google', function ($app, $config) {
            $client = new Google_Client();
            
            // Set the service account credentials
            $client->setAuthConfig($config['serviceAccount']['keyFilePath']);
            $client->setScopes([Google_Service_Drive::DRIVE_FILE]);
            
            // Use service account impersonation
            $client->useApplicationDefaultCredentials();

            $service = new Google_Service_Drive($client);
            
            // Pass folder ID and options
            $options = ['spaces' => 'drive'];
            $adapter = new GoogleDriveAdapter($service, $config['folderId'], $options);
            
            $filesystem = new Filesystem($adapter);

            return new \Illuminate\Filesystem\FilesystemAdapter($filesystem, $adapter, $config);
        });
    }
}