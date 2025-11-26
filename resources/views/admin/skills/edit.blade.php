@extends('layouts.admin')

@section('title', 'Edit Skill')

@section('content')
    <h1 class="mb-4">Edit Skill</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.skills.update', $skill) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Skill Name *</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $skill->name) }}" required>
                </div>
                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" class="form-control" id="category" name="category" value="{{ old('category', $skill->category) }}" placeholder="e.g., Frontend, Backend, Database">
                </div>
                <div class="mb-3">
                    <label for="proficiency" class="form-label">Proficiency (0-100)</label>
                    <input type="number" class="form-control" id="proficiency" name="proficiency" value="{{ old('proficiency', $skill->proficiency) }}" min="0" max="100">
                </div>
                <div class="mb-3">
                    <label for="icon" class="form-label">Icon Class/Name</label>
                    <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', $skill->icon) }}" placeholder="e.g., bi-code-slash or icon name">
                </div>
                <div class="mb-3">
                    <label for="order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="order" name="order" value="{{ old('order', $skill->order) }}">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Skill</button>
                    <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

