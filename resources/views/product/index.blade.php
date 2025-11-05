@extends('layouts.app')

@section('content')
    <div class="container py-3">
        <h3 class="mb-3">Product Management</h3>

        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Create Product</span>
                    </div>
                    <div class="card-body">
                        <form id="createProductForm" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control">
                                <small class="text-danger error-name"></small>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Slug</label>
                                <input type="text" name="slug" class="form-control">
                                <small class="text-danger error-slug"></small>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select">
                                    <option value="">Select</option>
                                    @foreach ($categories as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-danger error-category_id"></small>
                            </div>

                            <div class="mb-2">
                                <div class="mb-3">
                                    <label>Upload Images</label>
                                    <input type="file" id="product_images" name="images[]" multiple accept="image/*"
                                        class="form-control">
                                    <small class="text-danger error-images"></small>
                                </div>

                                <!-- Preview selected images -->
                                <div id="preview_multiple" class="d-flex gap-2 flex-wrap mt-2"></div>
                            </div>

                            <button class="btn btn-primary w-100" type="submit">Save</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="d-flex align-items-center mb-2 gap-2">
                    <input type="text" id="searchProduct" class="form-control" placeholder="Search by name or slug...">
                    <button id="refreshProductBtn" class="btn btn-outline-secondary">Refresh</button>
                </div>
                <div class="card">
                    <div class="card-body">
                        <table id="productTable" class="table table-bordered table-striped w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Slug</th>
                                    <th>Images</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="product-table-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Product Modal --}}
    <div class="modal fade" id="editProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editProductForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="edit_product_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <label class="form-label">Name</label>
                                    <input type="text" id="edit_product_name" name="name" class="form-control">
                                    <small class="text-danger error-edit-name"></small>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Slug</label>
                                    <input type="text" id="edit_product_slug" name="slug" class="form-control">
                                    <small class="text-danger error-edit-slug"></small>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Category</label>
                                    <select id="edit_category_id" name="category_id" class="form-select">
                                        @foreach ($categories as $c)
                                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-danger error-edit-category_id"></small>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Add New Images (optional)</label>
                                    <input type="file" name="images[]" id="edit_product_images" class="form-control"
                                        multiple accept="image/*">
                                    <small class="text-danger error-edit-images"></small>
                                    <div id="edit_preview_multiple" class="d-flex flex-wrap gap-2 mt-2"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Existing Images</label>
                                <div id="existingImages" class="d-flex flex-wrap gap-2"></div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary" type="submit">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        (function() {

            let dt = $('#productTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                scrollX: true,
                responsive: true,
            });

            fetchProducts();

            function renderProducts(items) {
                dt.clear();
                items.forEach((p, idx) => {
                    dt.row.add([
                        idx + 1,
                        p.name,
                        p.category ? p.category.name : '-',
                        p.slug,
                        p.images_count ?? 0,
                        `<button class="btn btn-sm btn-outline-primary edit-product" data-id="${p.id}" title="Edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-outline-danger delete-product" data-id="${p.id}" title="Delete"><i class="bi bi-trash"></i></button>
                        `

                    ]);
                });
                dt.draw();
            }

            function fetchProducts(search = '') {
                $.ajax({
                    url: "{{ route('product.index') }}",
                    data: {
                        search
                    },
                    success: function(data) {
                        renderProducts(data);
                    }
                });
            }

            $('#searchProduct').on('keyup', function() {
                fetchProducts($(this).val());
            });

            $('#refreshProductBtn').on('click', function() {
                $('#searchProduct').val('');
                fetchProducts();
            });

            // ===================== CREATE WITH DRAG & DROP =====================

            const fileInput = $('#product_images');
            let imagesArray = [];
            const MAX_SIZE = 5 * 1024 * 1024; // 5MB per file

            //  When user selects images

            fileInput.on('change', function() {
                const files = this.files;
                imagesArray = [];

                for (let file of files) {
                    if (!file.type.startsWith('image/')) continue;

                    if (file.size > MAX_SIZE) {
                        Swal.fire('Error', `"${file.name}" is larger than 5MB.`, 'error');
                        continue;
                    }

                    imagesArray.push(file);
                }
                renderPreview();
            });

            //  Render image previews

            function renderPreview() {
                const box = $('#preview_multiple');
                box.html('');
                imagesArray.forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onload = e => {
                        box.append(`
                    <div class="position-relative" style="width:90px;">
                        <img src="${e.target.result}" class="img-thumbnail"
                             style="width:90px; height:90px; object-fit:cover;">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-img"
                            data-index="${index}" style="transform:translate(40%,-40%); border-radius:50%;">×</button>
                    </div>
                `);
                    };
                    reader.readAsDataURL(file);
                });
            }

            // Remove image preview before uploading

            $(document).on('click', '.remove-img', function() {
                const index = $(this).data('index');
                imagesArray.splice(index, 1);
                renderPreview();

                // Also reset input files to keep everything consistent
                let dt = new DataTransfer();
                imagesArray.forEach(file => dt.items.add(file));
                fileInput[0].files = dt.files;
            });

            // Submit form using AJAX

            $('#createProductForm').off('submit').on('submit', function(e) {
                e.preventDefault();
                $('.text-danger').text("");

                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('product.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function() {
                        $('#createProductForm')[0].reset();
                        $('#preview_multiple').html('');
                        imagesArray = [];
                        Swal.fire('Success', 'Product saved!', 'success');
                        fetchProducts();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            $('.text-danger').text("");

                            if (errors.name) $('.error-name').text(errors.name[0]);
                            if (errors.slug) $('.error-slug').text(errors.slug[0]);
                            if (errors.category_id) $('.error-category_id').text(errors.category_id[
                                0]);

                            if (errors.images) {
                                $('.error-images').text(errors.images[0]);
                            }

                            Object.keys(errors).forEach(key => {
                                if (key.startsWith('images.')) {
                                    $('.error-images').append(errors[key][0] + '<br>');
                                }
                            });
                        }
                    }
                });
            });


            // ===================== EDIT PRODUCT =====================

            $(document).on('click', '.edit-product', function() {
                const id = $(this).data('id');
                $.get(`/products/${id}/edit`, function(prod) {
                    console.log(prod);

                    $('#edit_product_id').val(prod.id);
                    $('#edit_product_name').val(prod.name);
                    $('#edit_product_slug').val(prod.slug);
                    $('#edit_category_id').val(prod.category_id);

                    const wrap = $('#existingImages');
                    wrap.html('');
                    (prod.images || []).forEach(img => {
                        wrap.append(`
                            <div class="position-relative" style="width:90px;">
                                <img src="/storage/${img.image_path}" class="img-thumbnail" style="width:90px;height:90px;object-fit:cover;">
                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 delete-image"
                                        data-id="${img.id}" style="transform:translate(40%,-40%);border-radius:50%;">×</button>
                            </div>
                        `);
                    });

                    $('#edit_preview_multiple').html('');
                    $('#editProductModal').modal('show');
                });
            });

            $('#edit_product_images').on('change', function() {
                const box = $('#edit_preview_multiple');
                box.html('');
                [...this.files].forEach(file => {
                    const reader = new FileReader();
                    reader.onload = e => {
                        box.append(
                            `<img src="${e.target.result}" class="img-thumbnail" style="width:90px;height:90px;object-fit:cover;">`
                        );
                    }
                    reader.readAsDataURL(file);
                });
            });

            $('#editProductForm').on('submit', function(e) {
                e.preventDefault();
                const id = $('#edit_product_id').val();
                const fd = new FormData(this);
                $('.text-danger').text('');

                $.ajax({
                    url: `/products/${id}/update`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function() {
                        $('#editProductModal').modal('hide');
                        Swal.fire('Updated', 'Product updated', 'success');
                        $('#editProductForm')[0].reset();
                        fetchProducts();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            if (errors.name) $('.error-edit-name').text(errors.name[0]);
                            if (errors.slug) $('.error-edit-slug').text(errors.slug[0]);
                            if (errors.category_id) $('.error-edit-category_id').text(errors
                                .category_id[0]);

                            // For image validation errors (multiple images)
                            if (errors.images) $('.error-edit-images').text(errors.images[0]);

                            Object.keys(errors).forEach(key => {
                                if (key.startsWith('images.')) {
                                    $('.error-edit-images').append(errors[key][0] + '<br>');
                                }
                            });
                        } else {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                        }
                    }
                });
            });

            // ===================== DELETE IMAGE =====================

            $(document).on('click', '.delete-image', function() {
                const imageId = $(this).data('id');

                Swal.fire({
                    title: 'Delete this image?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Delete'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: `/product-image/${imageId}`,
                        method: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function() {
                            $(`.delete-image[data-id="${imageId}"]`).closest('div')
                                .remove();
                            Swal.fire('Deleted', 'Image removed', 'success');
                        },
                        error: function() {
                            Swal.fire('Error', 'Could not delete image', 'error');
                        }
                    });
                });
            });

            // ===================== DELETE PRODUCT =====================

            $(document).on('click', '.delete-product', function() {
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Delete this product?',
                    text: 'All images will be removed.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Delete'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: `/products/${id}`,
                        method: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function() {
                            Swal.fire('Deleted', 'Product removed', 'success');
                            fetchProducts();
                        },
                        error: function() {
                            Swal.fire('Error', 'Delete failed', 'error');
                        }
                    });
                });
            });

        })();
    </script>
@endsection
