@extends('layouts.admin')

@section('title', 'Experiences')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Experiences</h1>
        <a href="{{ route('admin.experiences.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Experience
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Period</th>
                            <th>Current</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($experiences as $experience)
                            <tr>
                                <td>{{ $experience->title }}</td>
                                <td>{{ $experience->company }}</td>
                                <td>{{ $experience->location ?: '-' }}</td>
                                <td>
                                    {{ $experience->start_date->format('M Y') }} - 
                                    {{ $experience->current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '-') }}
                                </td>
                                <td>
                                    @if($experience->current)
                                        <span class="badge bg-success">Current</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.experiences.edit', $experience) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.experiences.destroy', $experience) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No experiences found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $experiences->links() }}
        </div>
    </div>
@endsection

