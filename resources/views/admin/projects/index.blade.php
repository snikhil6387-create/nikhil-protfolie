@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Projects</h1>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Project
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Order</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                            <tr>
                                <td>
                                    @if($project->image)
                                        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary" style="width: 50px; height: 50px;"></div>
                                    @endif
                                </td>
                                <td>{{ $project->title }}</td>
                                <td>
                                    <span class="badge bg-{{ $project->status === 'published' ? 'success' : 'warning' }}">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($project->featured)
                                        <i class="bi bi-star-fill text-warning"></i>
                                    @endif
                                </td>
                                <td>{{ $project->order }}</td>
                                <td>{{ $project->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No projects found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $projects->links() }}
        </div>
    </div>
@endsection

