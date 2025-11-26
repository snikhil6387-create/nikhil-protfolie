@extends('layouts.admin')

@section('title', 'Education')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Education</h1>
        <a href="{{ route('admin.education.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Education
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Degree</th>
                            <th>Institution</th>
                            <th>Field of Study</th>
                            <th>Period</th>
                            <th>Current</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($education as $edu)
                            <tr>
                                <td>{{ $edu->degree }}</td>
                                <td>{{ $edu->institution }}</td>
                                <td>{{ $edu->field_of_study ?: '-' }}</td>
                                <td>
                                    {{ $edu->start_date->format('Y') }} - 
                                    {{ $edu->current ? 'Present' : ($edu->end_date ? $edu->end_date->format('Y') : '-') }}
                                </td>
                                <td>
                                    @if($edu->current)
                                        <span class="badge bg-success">Current</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.education.edit', $edu) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.education.destroy', $edu) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No education entries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $education->links() }}
        </div>
    </div>
@endsection

