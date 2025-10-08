<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\GoogleDriveService;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
    {
        $skills = Skill::latest()->paginate(10);
        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
          $titles = SkillTitle::all();
    return view('admin.skills.create', compact('titles'));
    }

    public function store(Request $request, GoogleDriveService $gdrive)
{
    $data = $request->validate([
        'skill_title_id' => 'required|exists:skill_titles,id',
        'name' => 'required|string|max:255',
        'level' => 'nullable|string|max:100',
        'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
    ]);

    // Handle icon upload to Google Drive
    if ($request->hasFile('icon')) {
        $iconFile = $request->file('icon');
        $iconFilename = time() . '_' . $iconFile->getClientOriginalName();

        // Upload to Google Drive
        $uploaded = $gdrive->uploadFile(
            $iconFile->getPathname(),
            $iconFilename,
            $iconFile->getClientMimeType()
        );

        // Make the file public
        $gdrive->makePublic($uploaded->id);

        // Store the file ID and public URL (you can store only one if you prefer)
        $data['icon'] = $uploaded->id;  // file ID
        $data['icon_url'] = $gdrive->getPublicUrlimg($uploaded->id); // displayable image URL
    }

    Skill::create($data);

    return redirect()->route('skills.index')->with('success', 'Skill added successfully.');
}

    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    // 'skill_title_id' => 'required|exists:skill_titles,id',
    //         'name' => 'required|string|max:255',
    //         'level' => 'nullable|string|max:100',
    //         'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
    //     ]);

    //     if ($request->hasFile('icon')) {
    //         $data['icon'] = $request->file('icon')->store('skills', 'public');
    //     }

    //     Skill::create($data);

    //     return redirect()->route('skills.index')->with('success', 'Skill added successfully.');
    // }

    public function edit(Skill $skill)
    {
          $titles = SkillTitle::all();
    return view('admin.skills.edit', compact('skill', 'titles'));
    }

    public function update(Request $request, Skill $skill, GoogleDriveService $gdrive)
{
    $data = $request->validate([
        'skill_title_id' => 'required|exists:skill_titles,id',
        'name' => 'required|string|max:255',
        'level' => 'nullable|string|max:100',
        'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
    ]);

    if ($request->hasFile('icon')) {
        // Delete old icon from Google Drive
        if ($skill->icon) {
            try {
                $gdrive->deleteFile($skill->icon);
            } catch (\Exception $e) {}
        }

        $iconFile = $request->file('icon');
        $iconFilename = time() . '_' . $iconFile->getClientOriginalName();

        $uploaded = $gdrive->uploadFile(
            $iconFile->getPathname(),
            $iconFilename,
            $iconFile->getClientMimeType()
        );

        $gdrive->makePublic($uploaded->id);

        $data['icon'] = $uploaded->id;
        $data['icon_url'] = $gdrive->getPublicUrlimg($uploaded->id);
    }

    $skill->update($data);

    return redirect()->route('skills.index')->with('success', 'Skill updated successfully.');
}

    // public function update(Request $request, Skill $skill)
    // {
    //     $data = $request->validate([
    // 'skill_title_id' => 'required|exists:skill_titles,id',
    //         'name' => 'required|string|max:255',
    //         'level' => 'nullable|string|max:100',
    //         'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
    //     ]);

    //     if ($request->hasFile('icon')) {
    //         if ($skill->icon && Storage::disk('public')->exists($skill->icon)) {
    //             Storage::disk('public')->delete($skill->icon);
    //         }
    //         $data['icon'] = $request->file('icon')->store('skills', 'public');
    //     }

    //     $skill->update($data);

    //     return redirect()->route('skills.index')->with('success', 'Skill updated successfully.');
    // }

    public function destroy(Skill $skill)
    {
        if ($skill->icon && Storage::disk('public')->exists($skill->icon)) {
            Storage::disk('public')->delete($skill->icon);
        }

        $skill->delete();

        return redirect()->route('skills.index')->with('success', 'Skill deleted successfully.');
    }   
}
