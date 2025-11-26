<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Contact;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Education;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stats = [
            'projects' => Project::count(),
            'published_projects' => Project::where('status', 'published')->count(),
            'skills' => Skill::count(),
            'experiences' => Experience::count(),
            'education' => Education::count(),
            'unread_messages' => Contact::where('read', false)->count(),
            'total_messages' => Contact::count(),
        ];

        $recentProjects = Project::latest()->limit(5)->get();
        $recentContacts = Contact::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProjects', 'recentContacts'));
    }
}

