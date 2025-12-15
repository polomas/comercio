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
                        <h3 class="mb-0">Product Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Product</li>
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
                                <h3 class="card-title">Product</h3>
                                @if ($productsModule['edit_access'] == 1 || $productsModule['full_access'] == 1)
                                    <a style="float:right; display-inile-block" class="btn btn-block btn-primary btn-sm"
                                        href="{{ url('admin/products/create') }}">
                                        Add Product
                                    </a>
                                @endif
                            </div>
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
                                <table id="products" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Product Name</th>
                                            <th>Product Code</th>
                                            <th>Product Color</th>
                                            <th>Product Category </th>
                                            <th>Parent Category </th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td>{{ $product->id }}</td>
                                                <td>{{ $product->product_name }}</td>
                                                <td>{{ $product->product_code }}</td>
                                                <td>{{ $product->product_color }}</td>
                                                <td>{{ $product['category']['name'] }}</td>
                                                <td>
                                                    @if (isset($product['category']['parentcategory']['name']))
                                                        {{ $product['category']['parentcategory']['name'] }}
                                                    @else
                                                        ROOT
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($productsModule['edit_access'] == 1 || $productsModule['full_access'] == 1)
                                                        @if ($product->status == 1)
                                                            <a class="updateProductStatus"
                                                                data-product-id="{{ $product->id }}" style='color:#3f6ed3'
                                                                href="
                              javascript:void(0)"><i
                                                                    class="fa fa-toggle-on"
                                                                data-status="Active"></i></a>@else<a
                                                                class="
                              updateProductStatus"
                                                                style="color:grey"
                                                                data-product-id="{{ $product->id }}"href="javascript:void(0)">
                                                                <i class="fa fa-toggle-off"
                                                                    data-status="Inactive"=""></i></a>
                                                        @endif &nbsp;
                                                    @endif
                                                    @if ($productsModule['edit_access'] == 1 || $productsModule['full_access'] == 1)
                                                        <a href="{{ url('admin/products/' . $product->id . '/edit') }}"><i
                                                                class="fas fa-edit"></i></a>
                                                    @endif
                                                    @if ($productsModule['full_access'] == 1)
                                                        <form action="{{ route('products.destroy', $product->id) }}"
                                                            method="POST" style="display: inline-block">@csrf
                                                            @method('DELETE')
                                                            <button type="button" class="deleteProductBtn"
                                                                data-id="{{ $product->id }}"
                                                                style="border:none; background:none; color:#b81d1d;"
                                                                title="Eliminar producto">
                                                                <i class="fas fa-trash"></i>
                                                            </button>


                                                        </form>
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
