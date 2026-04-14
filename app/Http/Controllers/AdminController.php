<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_jobs' => \App\Models\Job::count(),
            'total_users' => \App\Models\User::count(),
            'total_categories' => \App\Models\Category::count(),
            'total_applications' => \App\Models\Application::count()
        ];

        $recentJobs = \App\Models\Job::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentJobs'));
    }

    public function jobs()
    {
        return view('admin.jobs.index');
    }

    public function users()
    {
        return view('admin.users.index');
    }

    public function categories()
    {
        return view('admin.categories.index');
    }

    public function settings()
    {
        return view('admin.settings');
    }
}
