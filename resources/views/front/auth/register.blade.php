@extends('front.layout.layout')
@section('content')
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px;">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Register</h1>
            <div class="d-inline-flex">
                <p class="mb-0"><a href="{{ url('/') }}">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Register</p>
            </div>
        </div>
    </div>

    <div class="container-fluid pt-2">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Create an Account</span></h2>
        </div>
        <div class="row px-xl-5 justify-content-center">
            <div class="col-lg-5 mb-5">
                <div class="contact-form">
                    <div id="registerSuccess"></div>
                    <form name="registerForm" id="registerForm" novalidate>
                        @csrf
                        <div class="control-group mb-3">
                            <input type="text" class="form-control" name="name" id="registerName"
                                placeholder="Full Name" required>
                            <p class="help-block text-danger" data-error-for="name"></p>
                        </div>
                        <div class="control-group mb-3">
                            <input type="email" class="form-control" name="email" id="registerEmail" placeholder="Email"
                                required>
                            <p class="help-block text-danger" data-error-for="email"></p>
                        </div>
                        <div class="control-group mb-3">
                            <input type="password" class="form-control" name="password" id="registerPassword"
                                placeholder="Password" required>
                            <p class="help-block text-danger" data-error-for="password"></p>
                        </div>
                        <div class="control-group mb-3">
                            <input type="password" class="form-control" name="password_confirmation"
                                id="registerPasswordConfirmation" placeholder="Confirm Password" required>
                            <p class="help-block text-danger" data-error-for="password_confirmation"></p>
                        </div>
                        <div class="control-group mb-3">
                            <input type="tel" class="form-control" name="phone" id="registerPhone"
                                placeholder="Phone Number">
                            <p class="help-block text-danger" data-error-for="phone"></p>
                        </div>
                        <div class="control-group mb-3">
                            <input type="text" class="form-control" name="company" id="registerCompany"
                                placeholder="Company Name (for Vendors)">
                            <p class="help-block text-danger" data-error-for="company"></p>
                        </div>
                        <div class="control-group mb-3">
                            <label class="d-block mb-2">Register as:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="user_type" id="registerCustomer"
                                    value="Customer" checked>
                                <label class="form-check-label" for="registerCustomer">Customer</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="user_type" id="registerVendor"
                                    value="Vendor">
                                <label class="form-check-label" for="registerVendor">Vendor</label>
                            </div>
                            <p class="help-block text-danger" data-error-for="user_type"></p>
                        </div>
                        <div class="control-group mb-3">
                            <textarea class="form-control" name="address_line_1" id="registerAddress" placeholder="Address" rows="2"></textarea>
                            <p class="help-block text-danger" data-error-for="address_line_1"></p>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="city" id="registerCity"
                                    placeholder="City">
                                <p class="help-block text-danger" data-error-for="city"></p>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="province" id="registerProvince"
                                    placeholder="Province">
                                <p class="help-block text-danger" data-error-for="province"></p>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-primary py-2 px-4" type="submit"
                                id="registerButton">Register</button>
                        </div>
                    </form>
                    <p class="mt-3">Already have an account? <a href="{{ route('user.login') }}">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection

