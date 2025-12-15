@extends('admin.layout.layout')
@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Category Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Category</li>
                        </ol>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header" id="validator">
                                <h3 class="card-title">Categories</h3>
                                @if ($categoriesModule['edit_access'] == 1 || $categoriesModule['full_access'] == 1)
                                    <div class="button-container"
                                        style="float:right; display:inline-block; position:relative;">
                                        <a class="btn-glass btn-sm" href="{{ url('admin/categories/create') }}">
                                            Add Category
                                        </a>
                                        <div class="starburst"></div>
                                    </div>
                                @endif
                            </div>
                            <script>
                                document.querySelector('.btn-glass').addEventListener('mouseenter', () => {
                                    const burst = document.querySelector('.starburst');
                                    burst.innerHTML = ''; // limpia anteriores

                                    for (let i = 0; i < 12; i++) {
                                        const star = document.createElement('span');
                                        const angle = (Math.PI * 2 * i) / 12;
                                        const radius = 70;
                                        const x = Math.cos(angle) * radius + 'px';
                                        const y = Math.sin(angle) * radius + 'px';
                                        star.style.setProperty('--x', x);
                                        star.style.setProperty('--y', y);
                                        burst.appendChild(star);
                                    }
                                });
                            </script>

                            <!-- /.card-header -->
                            <div class="card-body" id="validator">
                                @if (Session::has('success_message'))
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            iziToast.success({
                                                title: 'Éxito',
                                                message: '{{ Session::get('success_message') }}',
                                                position: 'topRight',
                                                timeout: 3000,
                                                progressBar: true,
                                                close: true
                                            });
                                        });
                                    </script>
                                @endif
                                <!-- filepath: resources/views/your_view.blade.php -->
                                <table id="categories" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Parent Category</th>
                                            <th>URL</th>
                                            <th>Created On</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($categories as $category)
                                            <tr>
                                                <td>{{ $category->id }}</td>
                                                <td>{{ $category->name }}</td>
                                                <td>{{ $category->parentcategory->name ?? '' }}</td>
                                                <td>{{ $category->url }}</td>
                                                <td>{{ $category->created_at->format('F j, Y, g:i a') }}</td>
                                                <td>
                                                    {{-- Toggle status --}}
                                                    @if ($categoriesModule['edit_access'] == 1 || $categoriesModule['full_access'] == 1)
                                                        @if ($category->status == 1)
                                                            <a href="javascript:void(0)" class="updateCategoryStatus"
                                                                data-category-id="{{ $category->id }}"
                                                                style="color:#3f6ed3"><i
                                                                    class="
                              fas fa-toggle-on"
                                                                    data-status="Active">
                                                                </i></a>
                                                        @else
                                                            <a href="javascript:void(0)" class="updateCategoryStatus"
                                                                data-category-id="{{ $category->id }}" style="color:grey"><i
                                                                    class="
                                fas fa-toggle-off"
                                                                    data-status="Inactive"></i></a>
                                                        @endif
                                                        @if ($categoriesModule['edit_access'] == 1 || $categoriesModule['full_access'] == 1)
                                                            &nbsp;&nbsp;
                                                            {{-- Edit link --}}
                                                            <a
                                                                href="{{ url('admin/categories/' . $category->id . '/edit') }}">
                                                                <i class="fas fa-edit"></i></a>&nbsp;&nbsp;
                                                        @endif
                                                        @if ($categoriesModule['full_access'] == 1)
                                                            <form action="{{ route('categories.destroy', $category->id) }}"
                                                                method="POST" style="display:inline" class="delete-form"
                                                                data-id="{{ $category->id }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" class="btn-delete"
                                                                    style="border:none; background:none; color:#3f6dd3;"
                                                                    title="Delete Category">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            </div>
                            <!-- /.card-body -->

                        </div>
                        <!-- /.card -->

                        <!-- /.card -->
                    </div>
                    <!-- /.col -->

                    <!-- /.col -->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </main>
@endsection
