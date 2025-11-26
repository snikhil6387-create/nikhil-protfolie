@extends('layouts.admin')

@section('title', 'Skills')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Skills</h1>
        <a href="{{ route('admin.skills.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Skill
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Proficiency</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($skills as $skill)
                            <tr>
                                <td>{{ $skill->name }}</td>
                                <td>{{ $skill->category ?: 'General' }}</td>
                                <td>
                                    <div class="progress" style="width: 100px; height: 20px;">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $skill->proficiency }}%">
                                            {{ $skill->proficiency }}%
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $skill->order }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.skills.edit', $skill) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No skills found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $skills->links() }}
        </div>
    </div>
@endsection

