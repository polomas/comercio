@extends('front.layout.layout')
@section('content')
    <!-- Carousel Start -->
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px;">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Login</h1>
            <div class="d-inline-flex">
                <p class="mb-0"><a href="{{ url('/') }}">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Login</p>
            </div>
        </div>
    </div>
    <div class="container-fluid pt-2">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Login to Your Account</span></h2>
        </div>
        <div class="row px-xl-5 justify-content-center">
            <div class="col-lg-5 mb-5">
                <div class="contact-form">
                    <div id="loginSuccess"></div>
                    <form action="" name="forLogin" id="forLogin" novalidate>
                        @csrf
                        <div class="control-group mb-3">
                            <input type="email" class="form-control" name="email" id="loginEmail" placeholder="Email"
                                required>
                            <p class="help-block text-danger" data-error-for="email"></p>
                        </div>
                        <div class="control-group mb-3">
                            <input type="password" class="form-control" name="password" id="loginPassword"
                                placeholder="Password" required>
                            <p class="help-block text-danger" data-error-for="password"></p>
                        </div>
                        <div class="control-group mb-3">
                            <label for="" class="d-block mb-2">Login as:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="user_type" id="loginCustomer"
                                    value="Customer" checked>
                                <label class="form-check-label" for="loginCustomer">Customer</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="user_type" id="loginVendor"
                                    value="Vendor">
                                <label class="form-check-label" for="loginVendor">Vendor</label>
                            </div>
                            <p class="help-block text-danger" data-error-for="user_type"></p>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                        </div>
                        <div class="mb-3 text-end">
                            <a href="{{ route('user.password.forgot') }}" class="text-decoration-none">
                                Forgot your password?
                            </a>
                        </div>
                        <div><button class="btn btn-primary py-2 px-4" type="submit" id="loginButton">Login</button></div>
                    </form>
                    <p class="mt-3">Don't have an account? <a href="{{ route('user.register') }}">Register here</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Carousel End -->
@endsection
