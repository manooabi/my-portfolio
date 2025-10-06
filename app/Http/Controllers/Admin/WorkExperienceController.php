<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employer;
use App\Models\WorkExperience;
use Illuminate\Http\Request;

class WorkExperienceController extends Controller
{
    public function index()
    {
        $works = WorkExperience::latest()->paginate(10);
        return view('admin.work.index', compact('works'));
    }

    public function create()
    {
       $employers = Employer::all(); // fetch all employers for dropdown
        return view('admin.work.create', compact('employers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employer_id' => 'required|exists:employers,id', // updated
            'position_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_present' => 'nullable|boolean', // <-- add this

        ]);
        $data['is_present'] = $request->has('is_present') ? 1 : 0;

           // If currently working, nullify end_date
    if ($data['is_present']) {
        $data['end_date'] = null;
    }

        WorkExperience::create($data);

        return redirect()->route('work-experiences.index')->with('success', 'Work experience added successfully.');
    }

    public function edit(WorkExperience $workExperience)
    {
        $employers = Employer::all(); // fetch all employers for dropdown
        return view('admin.work.edit', compact('workExperience', 'employers'));
    }

    public function update(Request $request, WorkExperience $workExperience)
    {
        $data = $request->validate([
            'employer_id' => 'required|exists:employers,id', // updated
            'position_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
             'is_present' => 'nullable|boolean', // <-- add this

        ]);
        $data['is_present'] = $request->has('is_present') ? 1 : 0;

          if ($data['is_present']) {
        $data['end_date'] = null;
    }
    
        $workExperience->update($data);

        return redirect()->route('work-experiences.index')->with('success', 'Work experience updated successfully.');
    }

    public function destroy(WorkExperience $workExperience)
    {
        $workExperience->delete();
        return redirect()->route('work-experiences.index')->with('success', 'Work experience deleted successfully.');
    }
}
