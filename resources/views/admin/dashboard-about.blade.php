@extends('admin.layouts.app')

@section('title', 'About Page Management')

@section('content')
<div class="container-fluid">
    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> About Content</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Company Logo -->
                        <div class="mb-3">
                            <label class="form-label">Company Logo</label>
                            <div class="d-flex align-items-center">
                                @if($about && $about->logo)
                                    <img src="{{ asset('storage/'.$about->logo) }}" alt="Logo" class="img-thumbnail me-3" style="max-height: 100px;">
                                @endif
                                <input type="file" name="logo" class="form-control" style="width: auto;">
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $about->title ?? '' }}">
                        </div>

                        <!-- Lead Paragraph -->
                        <div class="mb-3">
                            <label class="form-label">Lead Paragraph</label>
                            <textarea name="lead_paragraph" class="form-control" rows="4">{{ $about->lead_paragraph ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <!-- Paragraph 2 -->
                        <div class="mb-3">
                            <label class="form-label">Paragraph 2</label>
                            <textarea name="paragraph_2" class="form-control" rows="4">{{ $about->paragraph_2 ?? '' }}</textarea>
                        </div>

                        <!-- Paragraph 3 -->
                        <div class="mb-3">
                            <label class="form-label">Paragraph 3</label>
                            <textarea name="paragraph_3" class="form-control" rows="4">{{ $about->paragraph_3 ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-forkaqy">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection