<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::latest()->paginate(10);
        return view('admin.education.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.education.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'institution' => 'required|string|max:255',
            'course_title' => 'required|string|max:255',
            'degree_type' => 'required|string|max:255',
            'duration' => 'nullable|string|max:255',
            'pass_category' => 'nullable|string|max:255',
        ]);

        Education::create($data);

        return redirect()->route('educations.index')->with('success', 'Education added successfully.');
    }

    public function edit(Education $education)
    {
        return view('admin.educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $data = $request->validate([
            'institution' => 'required|string|max:255',
            'course_title' => 'required|string|max:255',
            'degree_type' => 'required|string|max:255',
            'duration' => 'nullable|string|max:255',
            'pass_category' => 'nullable|string|max:255',
        ]);

        $education->update($data);

        return redirect()->route('educations.index')->with('success', 'Education updated successfully.');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        return redirect()->route('educations.index')->with('success', 'Education deleted successfully.');
    }
}
