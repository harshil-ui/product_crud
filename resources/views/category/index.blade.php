@extends('layouts.app')

@section('content')
    <div class="container py-3">
        <h3 class="mb-3">Category Management</h3>

        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">Create Category</div>
                    <div class="card-body">
                        <form id="createCategoryForm" enctype="multipart/form-data">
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
                                <label class="form-label">Image</label>
                                <input type="file" name="image" id="category_image" class="form-control">
                                <small class="text-danger error-image"></small>
                                <img id="preview_category"
                                    style="display:none;width:100px;height:100px;margin-top:10px;object-fit:cover;border:1px solid #ddd;border-radius:6px;">
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Save</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-2 gap-2">
                    <input type="text" id="search" class="form-control" placeholder="Search by name or slug...">
                    <button id="refreshBtn" class="btn btn-outline-secondary">Refresh</button>
                </div>
                <div class="card">
                    <div class="card-body">
                        <table id="categoryTable" class="table table-bordered table-striped w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="category-table-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editCategoryForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="edit_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label">Name</label>
                            <input type="text" id="edit_name" name="name" class="form-control">
                            <small class="text-danger edit-error-name"></small>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Slug</label>
                            <input type="text" id="edit_slug" name="slug" class="form-control">
                            <small class="text-danger edit-error-slug"></small>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Replace Image (optional)</label>
                            <input type="file" id="edit_image" name="image" class="form-control">
                            <small class="text-danger edit-error-image"></small>
                            <img id="edit_preview"
                                style="display:none;width:100px;height:100px;margin-top:10px;object-fit:cover;border:1px solid #ddd;border-radius:6px;">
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
    {{-- jQuery / DataTables / SweetAlert --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        (function() {

            let dt = $('#categoryTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                scrollX: true,
                responsive: true,
            });

            function renderRows(items) {
                dt.clear();

                items.forEach((cat, idx) => {
                    const img = cat.image ? `/storage/${cat.image}` : 'https://via.placeholder.com/80?text=NA';
                    dt.row.add([
                        idx + 1,
                        `<img src="${img}" style="width:60px;height:60px;object-fit:cover;">`,
                        cat.name,
                        cat.slug,
                        `
                        <button class="btn btn-sm btn-outline-primary edit-category" data-id="${cat.id}" title="Edit"><i class="bi bi-pencil-square"></i></button>
                        <button class="btn btn-sm btn-outline-danger delete-category" data-id="${cat.id}" title="Delete"><i class="bi bi-trash3"></i></button>`
                    ]);
                });

                dt.draw();
            }

            function fetchCategories(search = '') {
                $.ajax({
                    url: "{{ route('category.index') }}",
                    data: {
                        search
                    },
                    success: function(data) {
                        renderRows(data);
                    }
                });
            }

            fetchCategories();

            $('#search').on('keyup', function() {
                fetchCategories($(this).val());
            });

            $('#refreshBtn').on('click', function() {
                $('#search').val('');
                fetchCategories();
            });


            $('#createCategoryForm').on('submit', function(e) {
                e.preventDefault();

                $('.text-danger').text('');

                const formData = new FormData(this);

                $.ajax({
                    url: "{{ route('category.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function() {
                        $('#createCategoryForm')[0].reset();
                        $('#preview_category').hide();
                        Swal.fire('Success', 'Category created successfully!', 'success');
                        fetchCategories();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            if (errors.name) {
                                $('.error-name').text(errors.name[0]);
                            }
                            if (errors.slug) {
                                $('.error-slug').text(errors.slug[0]);
                            }
                            if (errors.image) {
                                $('.error-image').text(errors.image[0]);
                            }
                        } else {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                        }
                    }
                });
            });


            $(document).on('click', '.edit-category', function() {
                const id = $(this).data('id');
                $.get(`/categories/${id}/edit`, function(cat) {
                    $('#edit_id').val(cat.id);
                    $('#edit_name').val(cat.name);
                    $('#edit_slug').val(cat.slug);
                    $('#edit_preview').hide();
                    $('#editCategoryModal').modal('show');
                });
            });

            $('#editCategoryForm').on('submit', function(e) {
                e.preventDefault();
                const id = $('#edit_id').val();
                const fd = new FormData(this);
                $('.text-danger').text('');

                $.ajax({
                    url: `/categories/${id}/update`,
                    method: "POST",
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function() {
                        $('#editCategoryModal').modal('hide');
                        $('#createCategoryForm')[0].reset();
                        Swal.fire('Updated', 'Category updated', 'success');
                        fetchCategories();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            if (errors.name) {
                                $('.edit-error-name').text(errors.name[0]);
                            }
                            if (errors.slug) {
                                $('.edit-error-slug').text(errors.slug[0]);
                            }
                            if (errors.image) {
                                $('.edit-error-image').text(errors.image[0]);
                            }
                        } else {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                        }
                    }
                });
            });

            $(document).on('click', '.delete-category', function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Delete this category?',
                    text: "This action cannot be undone.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Delete'
                }).then((res) => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: `/categories/${id}`,
                            method: 'DELETE',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function() {
                                Swal.fire('Deleted', 'Category removed', 'success');
                                fetchCategories();
                            },
                            error: function() {
                                Swal.fire('Error', 'Delete failed', 'error');
                            }
                        });
                    }
                });
            });

            $('#category_image').on('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = e => $('#preview_category').attr('src', e.target.result).show();
                    reader.readAsDataURL(this.files[0]);
                }
            });

            $('#edit_image').on('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = e => $('#edit_preview').attr('src', e.target.result).show();
                    reader.readAsDataURL(this.files[0]);
                }
            });

        })();
    </script>
@endsection
