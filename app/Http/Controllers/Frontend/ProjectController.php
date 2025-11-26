<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::where('status', 'published')
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('frontend.projects.index', compact('projects'));
    }

    public function show($slug)
    {
        $project = Project::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedProjects = Project::where('status', 'published')
            ->where('id', '!=', $project->id)
            ->orderBy('order')
            ->limit(4)
            ->get();

        return view('frontend.projects.show', compact('project', 'relatedProjects'));
    }
}

