@extends('admin.layout.layout')
@section('content')
    <main class="app-main">
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Coupons Management</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Coupons</li>
                        </ol>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <div class="app-content">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header" id="validator">
                                <h3 class="card-title">Coupons</h3>
                                @if ($couponsModule['edit_access'] == 1 || $couponsModule['full_access'] == 1)
                                    <a style="float:right; display-inile-block" class="btn btn-block btn-primary btn-sm"
                                        href="{{ url('admin/coupons/create') }}">
                                        Add Coupon
                                    </a>
                                @endif
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body" id="validator">
                                @if (Session::has('success_message'))
                                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                        <strong>Success</strong>{{ Session::get('success_message') }}</strong>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                <table id="coupons" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Coupon Type</th>
                                            <th>Amount</th>
                                            <th>Expiry Date</th>
                                            <th>Staus</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($coupons as $coupon)
                                            <tr>
                                                <td>{{ $coupon->coupon_code }}</td>
                                                <td>{{ ucfirst($coupon->coupon_type) }}</td>
                                                <td>
                                                    {{ $coupon->amount }}
                                                    {{ $coupon->amount_type === 'percentage' ? '%' : 'INR' }}
                                                </td>
                                                <td>
                                                    {{ $coupon->expiry_date ? $coupon->expiry_date->format('F j, Y') : '-' }}
                                                </td>
                                                <td>
                                                    @if ($couponsModule['edit_access'] == 1 || $couponsModule['full_access'] == 1)
                                                        <a class="updateCouponStatus" id="coupon-{{ $coupon->id }}"
                                                            href="javascript:void(0)">
                                                            <i class="fas fa-toggle-{{ $coupon->status ? 'on' : 'off' }}"
                                                                data-status="{{ $coupon->status ? 'Active' : 'Inactive' }}"
                                                                style="color:{{ $coupon->status ? '#48c256' : 'grey' }}">
                                                            </i>
                                                        </a>
                                                    @else
                                                        <i class="fas fa-toggle-{{ $coupon->status ? 'on' : 'off' }}"
                                                            data-status="{{ $coupon->status ? 'Active' : 'Inactive' }}"
                                                            style="color:{{ $coupon->status ? '#48c256' : 'grey' }}">
                                                        </i>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($couponsModule['edit_access'] == 1 || $couponsModule['full_access'] == 1)
                                                        <a href="{{ route('coupons.edit', $coupon->id) }}">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        &nbsp;&nbsp;
                                                    @endif
                                                    @if ($couponsModule['full_access'] == 1)
                                                        <form action="{{ route('coupons.destroy', $coupon->id) }}"
                                                            method="POST" class="delete-brand-form"
                                                            style="display:inline-block">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="delete-coupons-btn"
                                                                style="border:none; background:none; color:#48c256;"
                                                                data-module="coupon" data-id="{{ $coupon->id }}">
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
    </main>
@endsection
