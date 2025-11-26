@extends('layouts.admin')

@section('title', 'Create Education')

@section('content')
    <h1 class="mb-4">Create New Education Entry</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.education.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="degree" class="form-label">Degree *</label>
                    <input type="text" class="form-control" id="degree" name="degree" value="{{ old('degree') }}" required placeholder="e.g., Bachelor of Science">
                </div>
                <div class="mb-3">
                    <label for="institution" class="form-label">Institution *</label>
                    <input type="text" class="form-control" id="institution" name="institution" value="{{ old('institution') }}" required>
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="{{ old('location') }}">
                </div>
                <div class="mb-3">
                    <label for="field_of_study" class="form-label">Field of Study</label>
                    <input type="text" class="form-control" id="field_of_study" name="field_of_study" value="{{ old('field_of_study') }}" placeholder="e.g., Computer Science">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5">{{ old('description') }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="start_date" class="form-label">Start Date *</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check mt-4">
                            <input type="checkbox" class="form-check-input" id="current" name="current" {{ old('current') ? 'checked' : '' }}>
                            <label class="form-check-label" for="current">Currently Enrolled</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="order" name="order" value="{{ old('order', 0) }}">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Create Education</button>
                    <a href="{{ route('admin.education.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

