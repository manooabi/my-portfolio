<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\PersonalInfo;
use App\Models\Project;
use App\Models\SkillTitle;
use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FrontendController extends Controller
{
    //
     public function index()
    {
        // Personal info (single row)
        $personal = PersonalInfo::first();

        // Skill titles with skills (eager load)
        $skillTitles = SkillTitle::with('skills')->get();

        // Projects: split into two groups:
        // - workProjects: projects that have an employer (belongsTo Employer)
        // - freelanceProjects: projects without an employer (self-employed/freelance)
        // NOTE: If your Projects table has a 'type' column, adapt the query accordingly.
        $projects = Project::with('employer')->latest()->get();
        $workProjects = $projects->filter(fn($p) => $p->employer_id !== null && $p->employer_id != 7);
    $freelanceProjects = $projects->filter(fn($p) => $p->employer_id === null || $p->employer_id == 7);

        // Education and experiences (ordered)
        $educations = Education::with('institution')
        ->orderByRaw("CASE WHEN end_date IS NULL THEN 0 ELSE 1 END DESC")
        ->orderByDesc('end_date')
        ->get();

       // $experiences = WorkExperience::with('employer')->orderByDesc('start_date')->get();
$experiences = WorkExperience::with('employer')
    ->orderByDesc('is_present')
    ->orderByDesc('start_date')
    ->get();
    
        return view('frontend.index', compact(
            'personal',
            'skillTitles',
            'workProjects',
            'freelanceProjects',
            'educations',
            'experiences'
        ));
    }

    // Contact form handler (sends email if mail configured; otherwise logs)
    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:4000',
        ]);

        $to = config('mail.from.address') ?: env('MAIL_TO');

        // Try to email if mail is configured. Otherwise log the submission.
        try {
            if ($to) {
                Mail::raw("From: {$data['name']} <{$data['email']}>\n\n{$data['message']}", function ($m) use ($data, $to) {
                    $m->to($to)->subject('Portfolio Contact: ' . $data['name']);
                    $m->replyTo($data['email'], $data['name']);
                });
            } else {
                throw new \Exception('No recipient configured');
            }
        } catch (\Throwable $e) {
            // fallback: log the message so nothing is lost
            //Log::info('Portfolio contact (fallback):', $data);
        }

        return back()->with('success', 'Thanks — your message was sent.');
    }
}
