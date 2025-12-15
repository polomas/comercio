@extends('admin.layout.layout')
@section('content')
    <style>
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --secondary: #6c757d;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --dark: #212529;
            --light: #f8f9fa;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        .app-content-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius);
            padding: 25px 30px;
            box-shadow: var(--box-shadow);
            border: 1px solid rgba(255, 255, 255, 0.15);
            margin-bottom: 30px;
        }

        .app-content-header h3 {
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .breadcrumb {
            background: transparent;
            margin: 0;
        }

        .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: white;
        }

        .breadcrumb-item.active {
            color: rgba(255, 255, 255, 0.6);
        }

        .app-content {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: none;
            background: transparent;
            margin-bottom: 30px;
        }

        .card-header {
            background: linear-gradient(135deg, #007bff 0%, #6c757d 100%);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 20px 25px;
            border: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.3rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body {
            padding: 30px;
            background: transparent;
            overflow-x: auto;
        }

        .btn {
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #007bff, #6c757d);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.4);
            background: linear-gradient(135deg, #0056b3, #495057);
            color: white;
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 0.85rem;
        }

        .btn-warning {
            background: rgba(255, 193, 7, 0.8);
            color: white;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .btn-warning:hover {
            background: rgba(255, 193, 7, 1);
            border-color: #ffc107;
            color: white;
        }

        .btn-danger {
            background: rgba(220, 53, 69, 0.8);
            color: white;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .btn-danger:hover {
            background: rgba(220, 53, 69, 1);
            border-color: #dc3545;
            color: white;
        }

        .table {
            color: white;
            margin-bottom: 0;
            background: transparent;
        }

        .table thead th {
            border-bottom: 2px solid rgba(0, 123, 255, 0.3);
            background: rgba(0, 123, 255, 0.1);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
            background: transparent;
        }

        .table tbody tr:nth-of-type(odd) {
            background: rgba(0, 123, 255, 0.05);
        }

        .table tbody tr:hover {
            background: rgba(0, 123, 255, 0.1);
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            color: rgba(255, 255, 255, 0.9);
            background: transparent;
        }

        .alert {
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            padding: 15px 20px;
            margin-bottom: 20px;
            color: white;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.15);
            border-color: rgba(40, 167, 69, 0.3);
        }

        .btn-close {
            background: rgba(255, 255, 255, 0.3);
            filter: brightness(0) invert(1);
        }

        .btn-close:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Pagination styling */
        .pagination {
            justify-content: center;
            margin-top: 30px;
        }

        .page-link {
            color: rgba(255, 255, 255, 0.7);
            background: rgba(0, 123, 255, 0.1);
            border: 1px solid rgba(0, 123, 255, 0.3);
            border-radius: 6px;
            margin: 0 4px;
            transition: var(--transition);
        }

        .page-link:hover,
        .page-item.active .page-link {
            background: linear-gradient(135deg, #007bff, #6c757d);
            color: white;
            border-color: #007bff;
        }
    </style>

    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>{{ __('Pages') }}
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active"><a href="#">{{ __('Pages') }}</a></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                @if (Session::has('success_message'))
                    <div class="alert alert-success alert-dismissable fade show">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Success!</strong> {{ Session::get('success_message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-list me-2"></i>All Pages
                        </h3>
                        <a href="{{ url('admin/pages/create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Page
                        </a>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>
                                        <i class="fas fa-hashtag me-2"></i>ID
                                    </th>
                                    <th>
                                        <i class="fas fa-heading me-2"></i>Title
                                    </th>
                                    <th>
                                        <i class="fas fa-link me-2"></i>URL
                                    </th>
                                    <th>
                                        <i class="fas fa-toggle-on me-2"></i>Status
                                    </th>
                                    <th>
                                        <i class="fas fa-sort me-2"></i>Sort
                                    </th>
                                    <th>
                                        <i class="fas fa-cog me-2"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pages as $page)
                                    <tr>
                                        <td>{{ $page->id }}</td>
                                        <td><strong>{{ $page->title }}</strong></td>
                                        <td>{{ $page->url }}</td>
                                        <td>
                                            @if ($page->status)
                                                <span class="badge bg-success">{{ __('Active') }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ __('Inactive') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $page->sort_order }}</td>
                                        <td>
                                            <div style="display: flex; gap: 8px; align-items: center;">
                                                <a href="{{ url('admin/pages/'.$page->id.'/edit') }}" class="btn btn-sm btn-warning" title="Edit Page">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $page->id }})" title="Delete Page">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{ $pages->links() }}
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Glamorous Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: linear-gradient(135deg, #007bff 0%, #6c757d 100%); color: white; border: none; border-radius: 20px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
                <div class="modal-header" style="border-bottom: 1px solid rgba(255, 255, 255, 0.2);">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle me-2" style="color: #ffc107;"></i>
                        Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div style="font-size: 4rem; margin-bottom: 20px;">
                        <i class="fas fa-trash-alt" style="color: #dc3545;"></i>
                    </div>
                    <h4 style="margin-bottom: 15px;">Are you sure?</h4>
                    <p style="color: rgba(255, 255, 255, 0.8); margin-bottom: 0;">
                        This action cannot be undone. The page will be permanently deleted.
                    </p>
                </div>
                <div class="modal-footer" style="border-top: 1px solid rgba(255, 255, 255, 0.2); justify-content: center;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.3); color: white;">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn" style="background: linear-gradient(135deg, #dc3545, #c82333); border: none;">
                        <i class="fas fa-trash me-2"></i>Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(pageId) {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const confirmBtn = document.getElementById('confirmDeleteBtn');

            confirmBtn.onclick = function() {
                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `{{ url('admin/pages') }}/${pageId}`;
                form.style.display = 'none';

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';

                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';

                form.appendChild(csrf);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();

                modal.hide();
            };

            modal.show();
        }
    </script>
@endsection
