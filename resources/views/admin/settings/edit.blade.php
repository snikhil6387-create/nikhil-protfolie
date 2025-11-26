@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <h1 class="mb-4">Portfolio Settings</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <h5 class="mb-3">Personal Information</h5>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $settings['name']) }}">
                </div>
                <div class="mb-3">
                    <label for="bio" class="form-label">Bio/Tagline</label>
                    <input type="text" class="form-control" id="bio" name="bio" value="{{ old('bio', $settings['bio']) }}">
                </div>
                <div class="mb-3">
                    <label for="about_me" class="form-label">About Me</label>
                    <textarea class="form-control" id="about_me" name="about_me" rows="5">{{ old('about_me', $settings['about_me']) }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="profile_image" class="form-label">Profile Image</label>
                    @if(!empty($settings['profile_image']))
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $settings['profile_image']) }}" alt="Profile Image" class="img-thumbnail" style="max-width: 200px; max-height: 200px; object-fit: cover;">
                            <p class="text-muted small mt-1">Current Image</p>
                        </div>
                    @endif
                    <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                    <small class="text-muted">Upload a new profile image (JPG, PNG, GIF - Max 2MB)</small>
                    <div class="mt-2">
                        <img id="imagePreview" src="#" alt="Preview" style="display: none; max-width: 200px; max-height: 200px; object-fit: cover; border-radius: 5px; margin-top: 10px;">
                    </div>
                </div>

                <hr>
                <h5 class="mb-3">Contact Information</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $settings['email']) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $settings['location']) }}">
                </div>

                <hr>
                <h5 class="mb-3">Social Links</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="github" class="form-label">GitHub URL</label>
                        <input type="url" class="form-control" id="github" name="github" value="{{ old('github', $settings['social_links']['github'] ?? '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="linkedin" class="form-label">LinkedIn URL</label>
                        <input type="url" class="form-control" id="linkedin" name="linkedin" value="{{ old('linkedin', $settings['social_links']['linkedin'] ?? '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="twitter" class="form-label">Twitter URL</label>
                        <input type="url" class="form-control" id="twitter" name="twitter" value="{{ old('twitter', $settings['social_links']['twitter'] ?? '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="facebook" class="form-label">Facebook URL</label>
                        <input type="url" class="form-control" id="facebook" name="facebook" value="{{ old('facebook', $settings['social_links']['facebook'] ?? '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="instagram" class="form-label">Instagram URL</label>
                        <input type="url" class="form-control" id="instagram" name="instagram" value="{{ old('instagram', $settings['social_links']['instagram'] ?? '') }}">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Image preview functionality
    document.getElementById('profile_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('imagePreview').style.display = 'none';
        }
    });
</script>
@endpush

