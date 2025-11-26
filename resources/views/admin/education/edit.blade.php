@extends('layouts.admin')

@section('title', 'Edit Education')

@section('content')
    <h1 class="mb-4">Edit Education Entry</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.education.update', $education) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="degree" class="form-label">Degree *</label>
                    <input type="text" class="form-control" id="degree" name="degree" value="{{ old('degree', $education->degree) }}" required>
                </div>
                <div class="mb-3">
                    <label for="institution" class="form-label">Institution *</label>
                    <input type="text" class="form-control" id="institution" name="institution" value="{{ old('institution', $education->institution) }}" required>
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $education->location) }}">
                </div>
                <div class="mb-3">
                    <label for="field_of_study" class="form-label">Field of Study</label>
                    <input type="text" class="form-control" id="field_of_study" name="field_of_study" value="{{ old('field_of_study', $education->field_of_study) }}">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $education->description) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="start_date" class="form-label">Start Date *</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date', $education->start_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date', $education->end_date ? $education->end_date->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check mt-4">
                            <input type="checkbox" class="form-check-input" id="current" name="current" {{ old('current', $education->current) ? 'checked' : '' }}>
                            <label class="form-check-label" for="current">Currently Enrolled</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="order" name="order" value="{{ old('order', $education->order) }}">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Education</button>
                    <a href="{{ route('admin.education.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

