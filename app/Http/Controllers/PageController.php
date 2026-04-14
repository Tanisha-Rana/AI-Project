<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function index()
    {
        $jobs = \App\Models\Job::where('status', 'active')->latest()->take(6)->get();
        return view('welcome', compact('jobs'));
    }

    public function search(Request $request)
    {
        $query = \App\Models\Job::where('status', 'active');

        // Text Search
        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('company', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
            });
        }

        // Location Search
        if ($request->filled('l')) {
            $query->where('location', 'like', '%' . $request->l . '%');
        }

        // Job Type Filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Remote Filter
        if ($request->has('remote')) {
            $query->where('location', 'like', '%remote%');
        }

        // Date Posted Filter
        if ($request->filled('date')) {
            if ($request->date == '24h') {
                $query->where('created_at', '>=', now()->subDay());
            } elseif ($request->date == '3d') {
                $query->where('created_at', '>=', now()->subDays(3));
            } elseif ($request->date == '7d') {
                $query->where('created_at', '>=', now()->subDays(7));
            }
        }

        $jobs = $query->latest()->paginate(10);
        
        if ($request->ajax()) {
            return view('pages.partials.job_list', compact('jobs'))->render();
        }

        return view('pages.search', compact('jobs'));
    }

    public function getJobDetail(Job $job)
    {
        return response()->json([
            'title' => $job->title,
            'company' => $job->company,
            'location' => $job->location,
            'type' => $job->type,
            'salary' => $job->salary,
            'description' => nl2br(e($job->description)),
            'apply_url' => route('jobs.apply', $job)
        ]);
    }

    public function companies()
    {
        return view('pages.companies');
    }

    public function salaries()
    {
        return view('pages.salaries');
    }

    public function resume()
    {
        return view('pages.resume');
    }

    public function postJob()
    {
        return view('pages.post-job');
    }

    public function login()
    {
        return view('pages.login');
    }

    public function profile()
    {
        $user = Auth::user();
        $applications = \App\Models\Application::where('user_id', $user->id)
                                              ->with('job')
                                              ->latest()
                                              ->get();
        return view('pages.profile', compact('user', 'applications'));
    }
}
