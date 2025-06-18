@extends('admin.layouts.app')

@section('title', 'Landing Page Management')

@section('content')
<div class="container-fluid">
    <div class="admin-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-sliders-h me-2"></i> Carousel Slides</h5>
            {{-- <button class="btn btn-forkaqy" data-bs-toggle="modal" data-bs-target="#addSlideModal">
                <i class="fas fa-plus me-1"></i> Add Slide
            </button> --}}
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Preview</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Button Text</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($carousels as $index => $carousel)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><img src="{{ asset('storage/' . $carousel->image) }}" class="img-thumbnail" style="width: 100px;"></td>
                            <td>{{ $carousel->title }}</td>
                            <td>{{ $carousel->description }}</td>
                            <td>{{ $carousel->button_text }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-forkaqy" data-bs-toggle="modal" data-bs-target="#editSlideModal{{ $carousel->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Add Slide (Proper Form) -->
    {{-- <div class="modal fade" id="addSlideModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="{{ route('admin.carousel.update', $carousel->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Carousel Slide</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Slide Image</label>
                                    <input type="file" name="image" class="form-control">
                                    <div class="form-text">Recommended size: 1920x1080px</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter title">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="Enter description"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" name="button_text" class="form-control" placeholder="e.g. Shop Now">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Button Link</label>
                                    <input type="text" name="button_link" class="form-control" placeholder="e.g. /products">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-forkaqy">Save Slide</button>
                    </div>
                </div>
            </form>
        </div>
    </div> --}}

    <!-- Modal Edit (All moved here) -->
    @foreach($carousels as $carousel)
    <div class="modal fade" id="editSlideModal{{ $carousel->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="{{ route('admin.carousel.update', $carousel->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Carousel Slide</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Slide Image</label><br>
                                    <img src="{{ asset('storage/' . $carousel->image) }}" class="img-thumbnail mb-2" style="width: 100px;">
                                    <input type="file" name="image" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ $carousel->title }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control">{{ $carousel->description }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" name="button_text" class="form-control" value="{{ $carousel->button_text }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Button Link</label>
                                    <input type="text" name="button_link" class="form-control" value="{{ $carousel->button_link }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-forkaqy">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endforeach

</div>
@endsection
