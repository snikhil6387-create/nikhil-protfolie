@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="mb-4">Dashboard</h1>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Projects</h5>
                    <h2>{{ $stats['projects'] }}</h2>
                    <small>{{ $stats['published_projects'] }} Published</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Skills</h5>
                    <h2>{{ $stats['skills'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Experience</h5>
                    <h2>{{ $stats['experiences'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Messages</h5>
                    <h2>{{ $stats['total_messages'] }}</h2>
                    <small>{{ $stats['unread_messages'] }} Unread</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Projects</h5>
                </div>
                <div class="card-body">
                    @forelse($recentProjects as $project)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong>{{ $project->title }}</strong>
                                <br>
                                <small class="text-muted">{{ $project->status }}</small>
                            </div>
                            <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-primary">Edit</a>
                        </div>
                    @empty
                        <p class="text-muted">No projects yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Messages</h5>
                </div>
                <div class="card-body">
                    @forelse($recentContacts as $contact)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong>{{ $contact->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $contact->subject }}</small>
                            </div>
                            @if(!$contact->read)
                                <span class="badge bg-danger">New</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted">No messages yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection


