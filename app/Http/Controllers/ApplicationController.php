<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $request, Job $job)
    {
        $user = Auth::user();

        // Check if already applied
        $exists = Application::where('user_id', $user->id)
                            ->where('job_id', $job->id)
                            ->exists();

        if ($exists) {
            return back()->with('error', 'You have already applied for this job.');
        }

        // Check if resume exists
        if (!$user->resume) {
            return redirect()->route('resume')->with('error', 'Please upload your resume before applying.');
        }

        Application::create([
            'user_id' => $user->id,
            'job_id' => $job->id,
            'resume' => $user->resume, // Save the current resume path
            'status' => 'applied',
        ]);

        return back()->with('success', 'Application submitted successfully.');
    }
}
