@extends('front.layout.layout')
@section('title', 'Edit Address')
@section('content')
    {{-- styles --}}
    <style>
        .payment-method-card {
            transition: all 0.3s ease;
            border: 2px solid transparent;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
        }

        .payment-method-card.border-primary {
            border-color: #007bff !important;
            background-color: #f8f9fa;
        }

        .address-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .address-card:hover {
            border-color: #007bff !important;
            background-color: #f8f9fa;
        }

        .address-card.selected {
            border-color: #007bff !important;
            background-color: #e3f2fd;
        }

        .postcode-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(0, 0, 0, 0.12);
            border-top-color: #333;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .form-loader {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #ffffff;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 8px;
        }

        .btn:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }

        .alert {
            border-radius: 8px;
        }

        .custom-control-input:checked~.custom-control-label::before {
            border-color: #007bff;
            background-color: #007bff;
        }
    </style>

    <!-- Topbar Start -->
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 150px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Edit Address</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="{{ url('/') }}">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0"><a href="{{ route('user.checkout.index') }}">Checkout</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Edit Address</p>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Edit Address Start -->
    <div class="container-fluid pt-2">
        <div class="row px-xl-5 justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="font-weight-semi-bold mb-0">Edit Delivery Address</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('user.checkout.update.address', $address) }}" method="post"
                            id="editAddressForm" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>First Name</label>
                                    <input class="form-control @error('first_name') is-invalid @enderror" type="text"
                                        name="first_name" id="first_name"
                                        value="{{ old('first_name', $address->first_name) }}" placeholder="Osw" required>
                                    @error('first_name')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>Last Name</label>
                                    <input class="form-control @error('last_name') is-invalid @enderror" type="text"
                                        name="last_name" id="last_name" value="{{ old('last_name', $address->last_name) }}"
                                        placeholder="Amay" required>
                                    @error('last_name')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>E-mail</label>
                                    <input class="form-control @error('email') is-invalid @enderror" type="email"
                                        name="email" id="email" value="{{ old('email', $address->email) }}"
                                        placeholder="osw@gmail.com" required>
                                    @error('email')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>Mobile No</label>
                                    <input class="form-control @error('mobile') is-invalid @enderror" type="tel"
                                        name="mobile" id="mobile" value="{{ old('mobile', $address->mobile) }}"
                                        placeholder="+111 222 333" required>
                                    @error('mobile')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>Address Line 1</label>
                                    <input class="form-control @error('address_line_1') is-invalid @enderror" type="text"
                                        name="address_line_1" id="address_line_1"
                                        value="{{ old('address_line_1', $address->address_line_1) }}"
                                        placeholder="House Number, Street Name" required>
                                    @error('address_line_1')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>Address Line 2</label>
                                    <input class="form-control @error('address_line_2') is-invalid @enderror" type="text"
                                        name="address_line_2" id="address_line_2"
                                        value="{{ old('address_line_2', $address->address_line_2) }}"
                                        placeholder="Apartment, Suite, Unit etc. (optional)">
                                    @error('address_line_2')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>Country</label>
                                    <select class="custom-select @error('country') is-invalid @enderror" name="country"
                                        id="country">
                                        @foreach ($countries as $c)
                                            <option value="{{ $c->name }}"
                                                {{ old('country', $address->country) == $c->name ? 'selected' : '' }}>
                                                {{ $c->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('country')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- City/Town --}}
                                <div class="col-md-6 form-group">
                                    <label>City</label>
                                    <input class="form-control @error('city') is-invalid @enderror" type="text"
                                        name="city" id="city" value="{{ old('city', $address->city) }}"
                                        placeholder="New Delhi" required>
                                    @error('city')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- County select (UK) --}}
                                <div class="col-md-6 form-group" id="county_select_wrapper">
                                    <label>County</label>
                                    <select class="custom-select @error('county') is-invalid @enderror" name="county"
                                        id="county_select">
                                        <option value="">-- Select County --</option>
                                        @foreach ($ukStates as $s)
                                            <option value="{{ $s->name }}"
                                                {{ old('county', $address->state) == $s->name ? 'selected' : '' }}>
                                                {{ $s->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('county')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- County text for non-UK --}}
                                <div class="col-md-6 form-group d-none" id="county_text_wrapper">
                                    <label>County / State</label>
                                    <input class="form-control @error('county_text') is-invalid @enderror" type="text"
                                        name="county_text" id="county_text"
                                        value="{{ old('county_text', $address->state) }}" placeholder="County / State">
                                    @error('county_text')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Postcode /ZIP + loader --}}
                                <div class="col-md-6 form-group">
                                    <label>ZIP / Postcode</label>
                                    <div class="input-group">
                                        <input class="form-control @error('postcode') is-invalid @enderror"
                                            type="text" name="postcode" id="postcode"
                                            value="{{ old('postcode', $address->zip) }}"
                                            placeholder="Postcode / Zip ( UK e.g. L18 JK)" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text d-none" style="background:white;border-left:0;"
                                                id="postcodeLoader">
                                                <span class="postcode-spinner"
                                                    style="display:inline-block;width:16px; height:16px;border:2px solid rgba(0,0,0,0.12); border-top-color:#333;border-radius:50%;animation:spin .8s linear infinite;"></span>
                                            </span>
                                        </div>
                                    </div>
                                    @error('postcode')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-12 form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="is_default"
                                            name="is_default" value="1"
                                            {{ old('is_default', $address->is_default) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_default">
                                            Set as default address
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-12 text-left mt-4">
                                    <button class="btn btn-primary font-weight-bold px-4" type="submit">
                                        <i data-ph-icon="check" class="mr-2"></i>Update Address
                                    </button>
                                    <a href="{{ route('user.checkout.index') }}"
                                        class="btn btn-secondary font-weight-bold px-4 ml-2">
                                        <i data-ph-icon="arrow-left" class="mr-2"></i>Cancel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Toggle entre selector de condado y campo de texto
            $("#country").on("change", function() {
                const country = $(this).val();
                const isUK = country === "United Kingdom";

                if (isUK) {
                    $("#county_select_wrapper").removeClass("d-none");
                    $("#county_text_wrapper").addClass("d-none");
                    $("#county_select").prop("required", true);
                    $("#county_text").prop("required", false);
                } else {
                    $("#county_select_wrapper").addClass("d-none");
                    $("#county_text_wrapper").removeClass("d-none");
                    $("#county_select").prop("required", false);
                    $("#county_text").prop("required", true);
                }
            });

            // Inicializar estado del país al cargar la página
            $("#country").trigger("change");

            // Búsqueda de código postal (opcional)
            $("#postcode").on("blur", function() {
                const postcode = $(this).val().trim();
                if (postcode && postcode.length > 3) {
                    // Aquí puedes agregar la función de búsqueda de código postal si la necesitas
                    console.log("Postcode lookup for:", postcode);
                }
            });
        });
    </script>
@endsection
