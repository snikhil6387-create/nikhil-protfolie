@extends('layouts.admin')

@section('title', 'Edit Experience')

@section('content')
    <h1 class="mb-4">Edit Experience</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.experiences.update', $experience) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Job Title *</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $experience->title) }}" required>
                </div>
                <div class="mb-3">
                    <label for="company" class="form-label">Company *</label>
                    <input type="text" class="form-control" id="company" name="company" value="{{ old('company', $experience->company) }}" required>
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $experience->location) }}">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $experience->description) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="start_date" class="form-label">Start Date *</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date', $experience->start_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date', $experience->end_date ? $experience->end_date->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check mt-4">
                            <input type="checkbox" class="form-check-input" id="current" name="current" {{ old('current', $experience->current) ? 'checked' : '' }}>
                            <label class="form-check-label" for="current">Current Position</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="order" name="order" value="{{ old('order', $experience->order) }}">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Experience</button>
                    <a href="{{ route('admin.experiences.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

