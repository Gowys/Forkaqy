@extends('admin.layouts.app')

@section('title', 'FAQ Management')

@section('content')

<div class="container-fluid">
    <!-- Tab Navigation -->
    <ul class="nav nav-tabs mb-4" id="faqTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="admin-faq-tab" data-bs-toggle="tab" data-bs-target="#admin-faq" type="button" role="tab">Admin FAQs</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="guest-questions-tab" data-bs-toggle="tab" data-bs-target="#guest-questions" type="button" role="tab">Guest Questions</button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="faqTabsContent">
        <!-- Tab 1: Admin FAQs -->
        <div class="tab-pane fade show active" id="admin-faq" role="tabpanel">
            <div class="admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-question-circle me-2"></i> Admin Created FAQs</h5>
                    <button class="btn btn-forkaqy" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                        <i class="fas fa-plus me-1"></i> Add FAQ
                    </button>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="sortable-faq" data-route="{{ route('admin.faq.update-order') }}">
                                @foreach($adminFaqs as $faq)
                                <tr data-id="{{ $faq->id }}">
                                    <td class="sortable-handle"><i class="fas fa-arrows-alt"></i> {{ $loop->iteration }}</td>
                                    <td>{{ $faq->question }}</td>
                                    <td>{{ Str::limit($faq->answer, 100) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $faq->status == 'published' ? 'success' : ($faq->status == 'draft' ? 'warning' : ($faq->status == 'answered' ? 'info' : 'secondary')) }}">
                                            {{ ucfirst($faq->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            {{-- <button class="btn btn-sm btn-outline-forkaqy edit-faq" 
                                                data-id="{{ $faq->id }}"
                                                data-question="{{ $faq->question }}"
                                                data-answer="{{ $faq->answer }}"
                                                data-status="{{ $faq->status }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editFaqModal">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </button> --}}
                                            <form action="{{ route('admin.faq.delete', $faq->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Guest Questions -->
        <div class="tab-pane fade" id="guest-questions" role="tabpanel">
            <div class="admin-card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i> Questions from Guests</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Question</th>
                                    <th>Guest Email</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($guestQuestions as $faq)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $faq->question }}</td>
                                    <td>{{ $faq->guest_email }}</td>
                                    <td>
                                        <span class="badge bg-{{ $faq->status == 'answered' ? 'info' : ($faq->status == 'draft' ? 'warning' : 'secondary') }}">
                                            {{ $faq->status == 'answered' ? 'Answered' : ucfirst($faq->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            {{-- <button class="btn btn-sm btn-outline-forkaqy answer-question" 
                                                data-id="{{ $faq->id }}"
                                                data-question="{{ $faq->question }}"
                                                data-answer="{{ $faq->answer }}"
                                                data-status="{{ $faq->status }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#answerQuestionModal">
                                                <i class="fas fa-reply me-1"></i> Answer
                                            </button> --}}
                                            <form action="{{ route('admin.faq.delete', $faq->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Answer Question Modal -->
    <div class="modal fade" id="answerQuestionModal" tabindex="-1" aria-labelledby="answerQuestionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Answer Guest Question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="answerQuestionForm" method="POST" action="{{ route('admin.faq.update', ['id' => '__ID__']) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" name="id" id="answerQuestionId">
                        <div class="mb-3">
                            <label class="form-label">Question</label>
                            <input type="text" name="question" id="answerQuestionQuestion" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Answer</label>
                            <textarea class="form-control" name="answer" id="answerQuestionAnswer" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" id="answerQuestionStatus" required>
                                <option value="published">Publish as FAQ</option>
                                <option value="answered">Mark as Answered</option>
                                <option value="draft">Save as Draft</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-forkaqy">Submit Answer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Add FAQ Modal -->
    <div class="modal fade" id="addFaqModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.faq.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Question</label>
                            <input type="text" name="question" class="form-control" placeholder="Enter question" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Answer</label>
                            <textarea class="form-control" name="answer" rows="4" placeholder="Enter answer" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-forkaqy">Save FAQ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit FAQ Modal -->
    <div class="modal fade" id="editFaqModal" tabindex="-1" aria-labelledby="editFaqModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editFaqForm" method="POST" action="{{ route('admin.faq.update', ['id' => '__ID__']) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" name="id" id="editFaqId">
                        <div class="mb-3">
                            <label class="form-label">Question</label>
                            <input type="text" name="question" id="edit_question" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Answer</label>
                            <textarea class="form-control" name="answer" id="edit_answer" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-forkaqy">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .sortable-handle {
        cursor: move;
    }
    .sortable-faq tr {
        background: white;
    }
    .sortable-faq tr.sortable-selected {
        background: #f8f9fa;
    }
    .badge.bg-info {
        background-color: #17a2b8 !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
<script>
    $(document).ready(function() {
    // EDIT FAQ MODAL HANDLING
    $(document).on('click', '.edit-faq', function() {
        var id = $(this).data('id');
        var question = $(this).data('question');
        var answer = $(this).data('answer');
        var status = $(this).data('status');
        
        console.log('Edit FAQ clicked:', {id, question, answer, status}); // Debugging
        
        $('#editFaqId').val(id);
        $('#edit_question').val(question);
        $('#edit_answer').val(answer);
        $('#edit_status').val(status);
        
        // Set form action with correct route
        var updateUrl = "{{ route('admin.faq.update', ['id' => ':id']) }}".replace(':id', id);
        $('#editFaqForm').attr('action', updateUrl);
        
        console.log('Form action set to:', updateUrl); // Debugging
        
        // Show the modal
        var editModal = new bootstrap.Modal(document.getElementById('editFaqModal'));
        editModal.show();
    });

    // FORM SUBMISSION HANDLING
    $('#editFaqForm').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');
        var formData = form.serialize();
        
        console.log('Submitting form to:', url, 'with data:', formData); // Debugging
        
        $.ajax({
            url: url,
            method: 'POST', // Tetap POST karena menggunakan method spoofing
            data: formData,
            headers: {
                'X-HTTP-Method-Override': 'PUT' // Explicit method override
            },
            success: function(response) {
                console.log('Success:', response);
                toastr.success(response.message || 'FAQ updated successfully');
                
                // Hide the modal
                var modal = bootstrap.Modal.getInstance(document.getElementById('editFaqModal'));
                modal.hide();
                
                // Reload the page to see changes
                setTimeout(function() {
                    location.reload();
                }, 1500);
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    $.each(errors, function(key, value) {
                        toastr.error(value[0]);
                    });
                } else {
                    toastr.error(xhr.responseJSON?.message || 'An error occurred while updating FAQ');
                }
            }
        });
    });
});
</script>
@endpush