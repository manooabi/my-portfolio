<?php
namespace App\Services;

use Google_Client;
use Google_Service_Drive;
use Google_Service_Drive_DriveFile;
use Google_Service_Drive_Permission;

class GoogleDriveService
{
    protected $client;
    protected $service;
    protected $tokenPath;
    protected $folderId;

    // public function __construct()
    // {
    //     // path to the OAuth client JSON you downloaded from Google
    //     $clientSecretPath = storage_path('app/google/client_secret_934973560447-qc13c14m4hmeptut85g44e1oe2kpb27v.apps.googleusercontent.com.json'); // adapt name
    //     $this->tokenPath = storage_path('app/google/token.json'); // where your token.json is
    //     $this->folderId = env('GOOGLE_DRIVE_FOLDER_ID');

    //     $client = new Google_Client();
    //     $client->setAuthConfig($clientSecretPath);
    //     // Use a broad scope to allow permission changes if you need public links:
    //     $client->setScopes([Google_Service_Drive::DRIVE]); 
    //     $client->setAccessType('offline'); // ensures refresh_token is returned
    //     $client->setPrompt('consent');

    //     // load stored token if exists
    //     if (file_exists($this->tokenPath)) {
    //         $token = json_decode(file_get_contents($this->tokenPath), true);
    //         $client->setAccessToken($token);

    //         // refresh if expired
    //         if ($client->isAccessTokenExpired()) {
    //             if (!empty($token['refresh_token'])) {
    //                 $newToken = $client->fetchAccessTokenWithRefreshToken($token['refresh_token']);
    //                 // keep refresh_token if not returned again
    //                 if (empty($newToken['refresh_token']) && !empty($token['refresh_token'])) {
    //                     $newToken['refresh_token'] = $token['refresh_token'];
    //                 }
    //                 $client->setAccessToken($newToken);
    //                 // save combined token
    //                 file_put_contents($this->tokenPath, json_encode($client->getAccessToken()));
    //             } else {
    //                 // No refresh token: need re-auth (re-run OAuth flow)
    //                 throw new \Exception('No refresh token present - re-authorize OAuth (visit /google/auth).');
    //             }
    //         }
    //     } else {
    //         throw new \Exception("Token not found at {$this->tokenPath}. Run OAuth flow to generate it.");
    //     }

    //     $this->client = $client;
    //     $this->service = new Google_Service_Drive($client);
    // }
    public function __construct()
{
    $this->folderId = env('GOOGLE_DRIVE_FOLDER_ID');

    $client = new Google_Client();
    $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
    $client->setScopes([Google_Service_Drive::DRIVE]);
    $client->setAccessType('offline'); // ensures refresh token works
    $client->setPrompt('consent');

    // Use refresh token from environment variable to generate access token
    $client->refreshToken(env('GOOGLE_DRIVE_REFRESH_TOKEN'));

    $this->client = $client;
    $this->service = new Google_Service_Drive($client);
}


    /**
     * Upload a local file (or stream contents) to the configured folder.
     * Returns the uploaded file object (id, webViewLink,...)
     */
    public function uploadFile(string $localPath, string $remoteName, string $mimeType = 'application/octet-stream')
    {
        $fileMetadata = new Google_Service_Drive_DriveFile([
            'name' => $remoteName,
            'parents' => [$this->folderId]
        ]);

        $content = file_get_contents($localPath);

        $file = $this->service->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => $mimeType,
            'uploadType' => 'multipart',
            'fields' => 'id,name,webViewLink,webContentLink'
        ]);

        return $file;
    }
public function deleteFile($fileId)
{
    try {
        $this->service->files->delete($fileId);
    } catch (\Exception $e) {
        \Log::error("Failed to delete file {$fileId}: " . $e->getMessage());
    }
}

    /**
     * Make a file public (anyone with link can read)
     */
    public function makePublic(string $fileId)
    {
        $permission = new Google_Service_Drive_Permission();
        $permission->setType('anyone');
        $permission->setRole('reader');

        $this->service->permissions->create($fileId, $permission, ['fields' => 'id']);
    }

    /**
     * Convenience: create public url from file id
     */
    public function getPublicUrl(string $fileId)
    {
        // webViewLink requires "fields" in the returned file; if not present, create a generic view link:
        return "https://drive.google.com/uc?id={$fileId}&export=view";
    }
    public function getPublicUrlimg($fileId)
{
    // For direct image display, use this format:
    return "https://lh3.googleusercontent.com/d/{$fileId}";
    
    // Alternative format (also works):
    // return "https://drive.google.com/thumbnail?id={$fileId}&sz=w1000";
}
public function getDirectImageUrl($fileId)
{
    return "https://drive.google.com/thumbnail?id={$fileId}&sz=w1000";
}
}
