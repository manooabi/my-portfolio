<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PersonalInfo;
use Illuminate\Http\Request;
use App\Services\GoogleDriveService;

use Illuminate\Support\Facades\Storage;

class PersonalInfoController extends Controller
{
    //
      public function edit()
    {
        $info = PersonalInfo::first(); // fetch the single row
        return view('admin.personal.edit', compact('info'));
    }
public function update(Request $request, GoogleDriveService $gdrive)
{
    $info = PersonalInfo::first();

    $data = $request->validate([
        'name' => 'nullable|string|max:255',
        'designation' => 'nullable|string|max:255',
        'bio' => 'nullable|string',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'cv' => 'nullable|mimes:pdf,doc,docx|max:5120',
        'linkedin' => 'nullable|url',
        'github' => 'nullable|url',
        'twitter' => 'nullable|url',
    ]);

    // Handle CV upload
    if ($request->hasFile('cv')) {
        // Delete old CV from Google Drive if you stored the previous file ID
        if ($info && $info->cv) {
            try {
                $gdrive->deleteFile($info->cv); // optional: implement deleteFile() in GoogleDriveService
            } catch (\Exception $e) {
                // silent fail
            }
        }

        $cvFile = $request->file('cv');
        $cvFilename = time().'_'.$cvFile->getClientOriginalName();
        $uploaded = $gdrive->uploadFile($cvFile->getPathname(), $cvFilename, $cvFile->getClientMimeType());
        $gdrive->makePublic($uploaded->id);
        $data['cv'] = $uploaded->id; // save file ID for future reference
        $data['cv_url'] = $gdrive->getPublicUrl($uploaded->id); // optional public URL
    }

    // Handle profile image
    if ($request->hasFile('profile_image')) {
        if ($info && $info->profile_image) {
            try {
                $gdrive->deleteFile($info->profile_image);
            } catch (\Exception $e) {}
        }

        $imageFile = $request->file('profile_image');
        $imageFilename = time().'_'.$imageFile->getClientOriginalName();
        $uploaded = $gdrive->uploadFile($imageFile->getPathname(), $imageFilename, $imageFile->getClientMimeType());
        $gdrive->makePublic($uploaded->id);
        $data['profile_image'] = $uploaded->id;
        $data['profile_image_url'] = $gdrive->getPublicUrlimg($uploaded->id);
    }

    // Handle social links
    $data['social_links'] = [
        'linkedin' => $request->linkedin,
        'github' => $request->github,
        'twitter' => $request->twitter,
    ];

    if ($info) {
        $info->update($data);
    } else {
        PersonalInfo::create($data);
    }

    return redirect()->back()->with('success', 'Personal info updated successfully.');
}



//    public function update(Request $request)
// {
//     $info = PersonalInfo::first();

//     $data = $request->validate([
//         'name' => 'nullable|string|max:255',
//         'designation' => 'nullable|string|max:255',
//         'bio' => 'nullable|string',
//         'email' => 'nullable|email|max:255',
//         'phone' => 'nullable|string|max:20',
//         'address' => 'nullable|string|max:255',
//         'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
//         'cv' => 'nullable|mimes:pdf,doc,docx|max:5120', // 5MB max
//         'linkedin' => 'nullable|url',
//         'github' => 'nullable|url',
//         'twitter' => 'nullable|url',
//     ]);

//     // ✅ Use Google Drive disk
//     $drive = Storage::disk('google');

//     // Handle CV upload
//     if ($request->hasFile('cv')) {
//         // Delete old CV from Google Drive (optional: only if you saved file ID or name earlier)
//         if ($info && $info->cv) {
//             try {
//                 $drive->delete($info->cv);
//             } catch (\Exception $e) {
//                 // Silent fail if file doesn't exist
//             }
//         }

//         $cvFile = $request->file('cv');
//         $cvFilename = time().'_'.$cvFile->getClientOriginalName();

//         $stream = fopen($cvFile->getPathname(), 'r+');
//         $drive->writeStream($cvFilename, $stream);
//         if (is_resource($stream)) fclose($stream);

//         $data['cv'] = $cvFilename; // you can also store file ID if needed
//     }

//     // Handle profile image
//     if ($request->hasFile('profile_image')) {
//         if ($info && $info->profile_image) {
//             try {
//                 $drive->delete($info->profile_image);
//             } catch (\Exception $e) {
//                 // ignore
//             }
//         }

//         $imageFile = $request->file('profile_image');
//         $imageFilename = time().'_'.$imageFile->getClientOriginalName();

//         $stream = fopen($imageFile->getPathname(), 'r+');
//         $drive->writeStream($imageFilename, $stream);
//         if (is_resource($stream)) fclose($stream);

//         $data['profile_image'] = $imageFilename;
//     }

//     // Handle social links
//     $data['social_links'] = [
//         'linkedin' => $request->linkedin,
//         'github' => $request->github,
//         'twitter' => $request->twitter,
//     ];

//     if ($info) {
//         $info->update($data);
//     } else {
//         PersonalInfo::create($data);
//     }

//     return redirect()->back()->with('success', 'Personal info updated successfully.');
// }

}
