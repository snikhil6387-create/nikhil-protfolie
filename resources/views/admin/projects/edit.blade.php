@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
    <h1 class="mb-4">Edit Project</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Title *</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $project->title) }}" required>
                </div>
                <div class="mb-3">
                    <label for="short_description" class="form-label">Short Description *</label>
                    <textarea class="form-control" id="short_description" name="short_description" rows="3" required>{{ old('short_description', $project->short_description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description *</label>
                    <textarea class="form-control" id="description" name="description" rows="10" required>{{ old('description', $project->description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Project Image</label>
                    @if($project->image)
                        <div class="mb-2">
                            <p class="text-muted small">Current Image:</p>
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="img-thumbnail" style="max-width: 300px; max-height: 300px; object-fit: cover;">
                        </div>
                    @endif
                    <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                    <small class="text-muted">Upload new image to replace current one (JPG, PNG, GIF - Max 2MB)</small>
                    <div class="mt-2">
                        <img id="imagePreview" src="#" alt="Preview" style="display: none; max-width: 300px; max-height: 300px; object-fit: cover; border-radius: 5px; margin-top: 10px;">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="technologies" class="form-label">Technologies (comma separated)</label>
                    <input type="text" class="form-control" id="technologies" name="technologies" value="{{ old('technologies', is_array($project->technologies) ? implode(', ', $project->technologies) : '') }}" placeholder="Laravel, PHP, MySQL, JavaScript">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="github_url" class="form-label">GitHub URL</label>
                        <input type="url" class="form-control" id="github_url" name="github_url" value="{{ old('github_url', $project->github_url) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="live_url" class="form-label">Live Demo URL</label>
                        <input type="url" class="form-control" id="live_url" name="live_url" value="{{ old('live_url', $project->live_url) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="order" class="form-label">Order</label>
                        <input type="number" class="form-control" id="order" name="order" value="{{ old('order', $project->order) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check mt-4">
                            <input type="checkbox" class="form-check-input" id="featured" name="featured" {{ old('featured', $project->featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="featured">Featured</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Project</button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            document.getElementById('imagePreview').style.display = 'none';
        }
    }
</script>
@endpush

