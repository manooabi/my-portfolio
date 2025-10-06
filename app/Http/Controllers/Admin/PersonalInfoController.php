<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PersonalInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonalInfoController extends Controller
{
    //
      public function edit()
    {
        $info = PersonalInfo::first(); // fetch the single row
        return view('admin.personal.edit', compact('info'));
    }

    public function update(Request $request)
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
            'cv' => 'nullable|mimes:pdf,doc,docx|max:5120', // 5MB max
            'linkedin' => 'nullable|url',
            'github' => 'nullable|url',
            'twitter' => 'nullable|url',
        ]);
// Handle CV upload
if ($request->hasFile('cv')) {
    if ($info && $info->cv && Storage::disk('public')->exists($info->cv)) {
        Storage::disk('public')->delete($info->cv);
    }
    $data['cv'] = $request->file('cv')->store('personal/cv', 'public');
}
        // Handle profile image
        if ($request->hasFile('profile_image')) {
            if ($info && $info->profile_image && Storage::disk('public')->exists($info->profile_image)) {
                Storage::disk('public')->delete($info->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('personal', 'public');
        }

        // Handle social links
        $social_links = [
            'linkedin' => $request->linkedin,
            'github' => $request->github,
            'twitter' => $request->twitter,
        ];
        $data['social_links'] = $social_links;

        if ($info) {
            $info->update($data);
        } else {
            PersonalInfo::create($data);
        }

        return redirect()->back()->with('success', 'Personal info updated successfully.');
    }
}
