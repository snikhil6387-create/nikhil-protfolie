@extends('layouts.frontend')

@section('title', 'Projects')

@section('content')
    <section class="section bg-light" style="margin-top: 76px; padding-top: 40px;">
        <div class="container">
            <h1 class="text-center mb-5">My Projects</h1>
            <div class="row">
                @forelse($projects as $project)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" class="card-img-top" alt="{{ $project->title }}" style="height: 250px; object-fit: cover;">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $project->title }}</h5>
                                <p class="card-text flex-grow-1">{{ Str::limit($project->short_description, 120) }}</p>
                                @if($project->technologies)
                                    <div class="mb-3">
                                        @foreach($project->technologies as $tech)
                                            <span class="badge bg-secondary me-1">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="d-flex gap-2">
                                    <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-primary">View Details</a>
                                    @if($project->github_url)
                                        <a href="{{ $project->github_url }}" target="_blank" class="btn btn-outline-dark">
                                            <i class="bi bi-github"></i>
                                        </a>
                                    @endif
                                    @if($project->live_url)
                                        <a href="{{ $project->live_url }}" target="_blank" class="btn btn-outline-success">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No projects available yet.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">
                {{ $projects->links() }}
            </div>
        </div>
    </section>
@endsection

