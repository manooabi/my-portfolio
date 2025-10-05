<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillTitle;
use Illuminate\Http\Request;

class SkillTitleController extends Controller
{
    public function index()
    {
        $titles = SkillTitle::latest()->paginate(10);
        return view('admin.skill_titles.index', compact('titles'));
    }

    public function create()
    {
        return view('admin.skill_titles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:skill_titles,name',
        ]);

        SkillTitle::create($data);

        return redirect()->route('skill-titles.index')->with('success', 'Skill title added successfully.');
    }

    public function edit(SkillTitle $skillTitle)
    {
        return view('admin.skill_titles.edit', compact('skillTitle'));
    }

    public function update(Request $request, SkillTitle $skillTitle)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:skill_titles,name,' . $skillTitle->id,
        ]);

        $skillTitle->update($data);

        return redirect()->route('skill-titles.index')->with('success', 'Skill title updated successfully.');
    }

    public function destroy(SkillTitle $skillTitle)
    {
        $skillTitle->delete();
        return redirect()->route('skill-titles.index')->with('success', 'Skill title deleted successfully.');
    }
}
