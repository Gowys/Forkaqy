@extends('admin.layouts.app')

@section('title', 'Contact Us Management')

@section('content')

<div class="container-fluid">
    <div class="admin-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-envelope me-2"></i> Contact Information</h5>
            <button class="btn btn-forkaqy" data-bs-toggle="modal" data-bs-target="#editContactModal">
                <i class="fas fa-edit me-1"></i> Edit Info
            </button>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <strong>Contact Email:</strong> {{ $contact->contact_email ?? 'Not set' }}
                </li>
                <li class="list-group-item">
                    <strong>Order Email:</strong> {{ $contact->order_email ?? 'Not set' }}
                </li>
                <li class="list-group-item">
                    <strong>Phone:</strong> {{ $contact->phone ?? 'Not set' }}
                </li>
                <li class="list-group-item">
                    <strong>Customer Service Hours:</strong> {{ $contact->customer_service_hours ?? 'Not set' }}
                </li>
                <li class="list-group-item">
                    <strong>WhatsApp Group:</strong> {{ $contact->whatsapp_group_url ? 'Set' : 'Not set' }}
                </li>
                <li class="list-group-item">
                    <strong>Address:</strong> {{ $contact->address ?? 'Not set' }}
                </li>
                <li class="list-group-item">
                    <strong>Shopee URL:</strong> {{ $contact->shopee_url ? 'Set' : 'Not set' }}
                </li>
                <li class="list-group-item">
                    <strong>Tokopedia URL:</strong> {{ $contact->tokopedia_url ? 'Set' : 'Not set' }}
                </li>
                <li class="list-group-item">
                    <strong>TikTok Shop URL:</strong> {{ $contact->tiktok_url ? 'Set' : 'Not set' }}
                </li>
            </ul>
        </div>
    </div>

    <!-- Edit Contact Modal -->
    <div class="modal fade" id="editContactModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Contact Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.contact.update') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" class="form-control" name="contact_email" value="{{ $contact->contact_email ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Order Email</label>
                            <input type="email" class="form-control" name="order_email" value="{{ $contact->order_email ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" value="{{ $contact->phone ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Customer Service Hours</label>
                            <input type="text" class="form-control" name="customer_service_hours" value="{{ $contact->customer_service_hours ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">WhatsApp Group URL</label>
                            <input type="url" class="form-control" name="whatsapp_group_url" value="{{ $contact->whatsapp_group_url ?? '' }}" placeholder="https://chat.whatsapp.com/...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2">{{ $contact->address ?? '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Shopee URL</label>
                            <input type="url" class="form-control" name="shopee_url" value="{{ $contact->shopee_url ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tokopedia URL</label>
                            <input type="url" class="form-control" name="tokopedia_url" value="{{ $contact->tokopedia_url ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">TikTok Shop URL</label>
                            <input type="url" class="form-control" name="tiktok_url" value="{{ $contact->tiktok_url ?? '' }}">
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