@extends('admin.layouts.app')

@section('title', 'Logo Settings')

@section('content')
<div class="container-fluid">
    <div class="admin-card mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-image me-2"></i> Logo Settings</h5>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form action="{{ route('admin.logo.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Current Logo</label>
                            <div class="border p-3 text-center rounded">
                                @if($logo && $logo->logo_path)
                                    <img src="{{ asset('storage/' . $logo->logo_path) }}" alt="Current Logo" class="img-fluid" style="max-height: 100px;">
                                @else
                                    <p class="text-muted">No logo uploaded yet.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="logoUpload" class="form-label">Upload New Logo</label>
                            <input class="form-control" type="file" id="logoUpload" name="logo" required>
                            <div class="form-text">Recommended size: 200x60px, PNG format</div>
                        </div>
                        <button type="submit" class="btn btn-forkaqy">
                            <i class="fas fa-save me-1"></i> Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
