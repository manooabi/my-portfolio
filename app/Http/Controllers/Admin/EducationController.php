<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Institution;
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
           $institutions = Institution::all();
            return view('admin.education.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'course_title' => 'required|string|max:255',
            'degree_type' => 'required|string|max:255',
            'duration' => 'nullable|string|max:255',
            'pass_category' => 'nullable|string|max:255',
            'start_date' => 'nullable|integer|min:1900|max:' . date('Y'),
    'end_date' => 'nullable|integer|min:1900|max:' . date('Y'),
        ]);

        Education::create($data);

        return redirect()->route('educations.index')->with('success', 'Education added successfully.');
    }

    public function edit(Education $education)
    {
           $institutions = Institution::all();
            return view('admin.education.edit', compact('education', 'institutions'));
    }

    public function update(Request $request, Education $education)
    {
        $data = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'course_title' => 'required|string|max:255',
            'degree_type' => 'required|string|max:255',
            'duration' => 'nullable|string|max:255',
            'pass_category' => 'nullable|string|max:255',
            'start_date' => 'nullable|integer|min:1900|max:' . date('Y'),
    'end_date' => 'nullable|integer|min:1900|max:' . date('Y'),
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
