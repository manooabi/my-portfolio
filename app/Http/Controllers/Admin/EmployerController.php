<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employer;
use Illuminate\Http\Request;

class EmployerController extends Controller
{
     public function index()
    {
        $employers = Employer::latest()->paginate(10);
        return view('admin.employers.index', compact('employers'));
    }

    public function create()
    {
        return view('admin.employers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:employers,name',
        ]);

        Employer::create($data);

        return redirect()->route('employers.index')->with('success', 'Employer added successfully.');
    }

    public function edit(Employer $employer)
    {
        return view('admin.employers.edit', compact('employer'));
    }

    public function update(Request $request, Employer $employer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:employers,name,' . $employer->id,
        ]);

        $employer->update($data);

        return redirect()->route('employers.index')->with('success', 'Employer updated successfully.');
    }

    public function destroy(Employer $employer)
    {
        $employer->delete();
        return redirect()->route('employers.index')->with('success', 'Employer deleted successfully.');
    }
}
