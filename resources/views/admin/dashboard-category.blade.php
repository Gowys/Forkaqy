@extends('admin.layouts.app')

@section('title', 'Category & Product Management')

@section('content')
<div class="container-fluid">
    <!-- Categories Table -->
    <div class="admin-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-tags me-2"></i> Categories</h5>
            <button class="btn btn-forkaqy" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="fas fa-plus me-1"></i> Add Category
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-forkaqy edit-category" 
                                        data-id="{{ $category->id }}"
                                        data-name="{{ $category->name }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-category" 
                                        data-id="{{ $category->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Products Table -->
    <div class="admin-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i> Products</h5>
            <button class="btn btn-forkaqy" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="fas fa-plus me-1"></i> Add Product
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Links</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}" class="img-thumbnail" style="width: 60px;">
                                @else
                                <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>IDR {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    @if($product->shopee_link)
                                    <a href="{{ $product->shopee_link }}" target="_blank" class="btn btn-outline-primary">Shopee</a>
                                    @endif
                                    @if($product->tokopedia_link)
                                    <a href="{{ $product->tokopedia_link }}" target="_blank" class="btn btn-outline-success">Tokopedia</a>
                                    @endif
                                    @if($product->tiktok_link)
                                    <a href="{{ $product->tiktok_link }}" target="_blank" class="btn btn-outline-dark">TikTok</a>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-forkaqy edit-product" 
                                        data-id="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-category_id="{{ $product->category_id }}"
                                        data-price="{{ $product->price }}"
                                        data-description="{{ $product->description }}"
                                        data-shopee_link="{{ $product->shopee_link }}"
                                        data-tokopedia_link="{{ $product->tokopedia_link }}"
                                        data-tiktok_link="{{ $product->tiktok_link }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-product" 
                                        data-id="{{ $product->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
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

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addCategoryForm" action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter category name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Image</label>
                        <input type="file" class="form-control" name="image">
                        <div class="form-text">Optional. Recommended size: 800x800px</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-forkaqy">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCategoryForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="editCategoryName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Image</label>
                        <input type="file" class="form-control" name="image">
                        <div class="form-text">Optional. Recommended size: 800x800px</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-forkaqy">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addProductForm" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Product Image</label>
                                <input type="file" class="form-control" name="image" required>
                                <div class="form-text">Recommended size: 800x800px</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter product name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category_id" required>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Price (IDR)</label>
                                <input type="number" class="form-control" name="price" placeholder="Enter price" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3" placeholder="Enter description"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Shopee Link</label>
                                <input type="url" class="form-control" name="shopee_link" placeholder="Enter Shopee URL">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tokopedia Link</label>
                                <input type="url" class="form-control" name="tokopedia_link" placeholder="Enter Tokopedia URL">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">TikTok Link</label>
                                <input type="url" class="form-control" name="tiktok_link" placeholder="Enter TikTok URL">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-forkaqy">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editProductForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Product Image</label>
                                <input type="file" class="form-control" name="image">
                                <div class="form-text">Leave empty to keep current image</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="editProductName" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" id="editProductCategory" name="category_id" required>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Price (IDR)</label>
                                <input type="number" class="form-control" id="editProductPrice" name="price" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" id="editProductDescription" name="description" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Shopee Link</label>
                                <input type="url" class="form-control" id="editProductShopee" name="shopee_link">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tokopedia Link</label>
                                <input type="url" class="form-control" id="editProductTokopedia" name="tokopedia_link">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">TikTok Link</label>
                                <input type="url" class="form-control" id="editProductTiktok" name="tiktok_link">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-forkaqy">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this item?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // CSRF Setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Edit Category
        $(document).on('click', '.edit-category', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
            
            $('#editCategoryName').val(name);
            $('#editCategoryForm').attr('action', '/admin/categories/' + id);
            $('#editCategoryModal').modal('show');
        });
        
        // Delete Category
        $(document).on('click', '.delete-category', function() {
            var id = $(this).data('id');
            $('#deleteForm').attr('action', '/admin/categories/' + id);
            $('#deleteConfirmationModal').modal('show');
        });
        
        // Edit Product
        $(document).on('click', '.edit-product', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
            var category_id = $(this).data('category_id');
            var price = $(this).data('price');
            var description = $(this).data('description');
            var shopee_link = $(this).data('shopee_link');
            var tokopedia_link = $(this).data('tokopedia_link');
            var tiktok_link = $(this).data('tiktok_link');
            
            $('#editProductName').val(name);
            $('#editProductCategory').val(category_id);
            $('#editProductPrice').val(price);
            $('#editProductDescription').val(description);
            $('#editProductShopee').val(shopee_link);
            $('#editProductTokopedia').val(tokopedia_link);
            $('#editProductTiktok').val(tiktok_link);
            
            $('#editProductForm').attr('action', '/admin/products/' + id);
            $('#editProductModal').modal('show');
        });
        
        // Delete Product
        $(document).on('click', '.delete-product', function() {
            var id = $(this).data('id');
            $('#deleteForm').attr('action', '/admin/products/' + id);
            $('#deleteConfirmationModal').modal('show');
        });

        // Handle form submission
        $('#editCategoryForm, #addCategoryForm, #editProductForm, #addProductForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action');
            var method = form.attr('method');
            var formData = new FormData(form[0]);

            $.ajax({
                url: url,
                type: method,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(xhr) {
                    alert('Error: ' + xhr.responseText);
                }
            });
        });

        // Handle delete form submission
        $('#deleteForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action');

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _method: 'DELETE'
                },
                success: function(response) {
                    location.reload();
                },
                error: function(xhr) {
                    alert('Error: ' + xhr.responseText);
                }
            });
        });
    });
</script>
@endsection