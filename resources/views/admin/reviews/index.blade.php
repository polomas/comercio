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
                        <h3 class="mb-0">Review Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Reviews</li>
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
                                <h3 class="card-title">Reviews</h3>
                                @if ($reviewsModule['edit_access'] == 1 || $reviewsModule['full_access'] == 1)
                                @endif
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body" id="validator">
                                <table id="reviews" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>User</th>
                                            <th>Rating</th>
                                            <th>Review</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($reviews as $review)
                                            <tr>
                                                <td>{{ $review->product->product_name ?? 'N/A' }}</td>
                                                <td>
                                                    @if ($review->user_id && $review->user)
                                                        {{ $review->user->name }} (Registrado)
                                                    @elseif($review->name)
                                                        {{ $review->name }} (Invitado)
                                                    @else
                                                        Anónimo
                                                    @endif
                                                </td>
                                                <td>{{ $review->rating }}</td>
                                                <td>{{ $review->review }}</td>
                                                <td>
                                                    @if ($reviewsModule['edit_access'] == 1 || $reviewsModule['full_access'] == 1)
                                                        <a href="javascript:void(0)" class="update-review-status"
                                                            id="review-{{ $review->id }}" data-id="{{ $review->id }}">
                                                            <i class="fa fa-toggle-{{ $review->status ? 'on' : 'off' }}"
                                                                style="color:{{ $review->status ? '#3f6ed3' : 'grey' }}"
                                                                data-status="{{ $review->status ? 'Active' : 'Inactive' }}"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($reviewsModule['edit_access'] == 1 || $reviewsModule['full_access'] == 1)
                                                        <a href="{{ route('reviews.edit', $review->id) }}"><i
                                                                class="fas fa-edit"></i></a>&nbsp;
                                                    @endif
                                                    @if ($reviewsModule['full_access'] == 1)
                                                        <form action="{{ route('reviews.destroy', $review->id) }}"
                                                            method="POST" style="display: inline-block">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="opcionesPar"
                                                                data-id="{{ $review->id }}"
                                                                style="border:none; background:none; color:#b81d1d; transition: all 0.3s ease;"
                                                                title="Eliminar review"
                                                                onmouseover="this.style.color='#48c256'; this.style.transform='scale(1.2)';"
                                                                onmouseout="this.style.color='#b81d1d'; this.style.transform='scale(1)';">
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
