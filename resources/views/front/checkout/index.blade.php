@extends('front.layout.layout')
@section('title', 'Checkout')
@section('content')
    {{-- styles --}}
    <style>
        /* checkout.css */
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
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Checkout</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="{{ url('/') }}">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Checkout</p>
            </div>
        </div>
    </div>
    <!-- Page Header End -->
    <!-- Checkout Start -->
    <div class="container-fluid pt-2">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="font-weight-semi-bold mb-0">Saved Addresses</h4>
                        <button class="btn btn-sm btn-primary font-weight-bold" type="button" data-toggle="collapse"
                            data-target="#add-address-form" id="add-address-btn">+ Add Delivery Address
                        </button>
                    </div>
                    @forelse ($addresses as $address)
                        <div class="border p-3 mb-3">
                            <div class="custom-control custom-radio mb-2">
                                <input type="radio" class="custom-control-input" id="address{{ $address->id }}"
                                    name="selected_address" value="{{ $address->id }}"
                                    @if (old('selected_address', $selectedAddressId ?? null) == $address->id) checked @endif>
                                <label class="custom-control-label d-block" for="address{{ $address->id }}">
                                    <strong>{{ $address->full_name ?? $address->first_name . ' ' . ($address->last_name ?? '') }}</strong>
                                    @if ($address->is_default)
                                        <span class="badge badge-primary ml-2">Default</span>
                                    @endif
                                    <br>
                                    {!! nl2br(e($address->address_line_1)) !!}<br>
                                    @if ($address->address_line_2)
                                        {!! nl2br(e($address->address_line_2)) !!}<br>
                                    @endif
                                    {{ $address->city }}, {{ $address->state }} - {{ $address->zip }}<br>
                                    Mobile: {{ $address->mobile }}
                                </label>
                            </div>
                            <div class="d-flex">
                                <!-- Edit Button -->
                                <a href="{{ route('user.checkout.edit.address', $address) }}"
                                    class="btn btn-sm btn-outline-primary mr-2">
                                    <i data-ph-icon="pencil-simple" class="mr-1"></i>Edit
                                </a>

                                <!-- Set as Default Button (if not already default) -->
                                @if (!$address->is_default)
                                    <form action="{{ route('user.checkout.set.default.address', $address) }}"
                                        method="POST" class="mr-2">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i data-ph-icon="star" class="mr-1"></i>Set Default
                                        </button>
                                    </form>
                                @endif

                                <!-- Delete Button -->
                                <form action="{{ route('user.checkout.delete.address', $address) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this address?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i data-ph-icon="trash" class="mr-1"></i>Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-info">
                            <p class="mb-0">No addresses found. Please add a shipping address.</p>
                        </div>
                    @endforelse

                    {{-- Add Address collapse -- will auto-open on validation errors --}}
                    <div class="collapse mb-4 {{ $errors->any() ? 'show' : '' }}" id="add-address-form">
                        <h4 class="font-weight-semi-bold mb-4">Add Delivery Address</h4>
                        <form action="{{ route('user.checkout.add.address') }}" method="post" id="checkoutAddAddressForm"
                            novalidate>
                            @csrf
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>First Name</label>
                                    <input class="form-control @error('first_name') is-invalid @enderror" type="text"
                                        name="first_name" id="first_name" value="{{ old('first_name') }}" placeholder="Osw"
                                        required>
                                    @error('first_name')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>Last Name</label>
                                    <input class="form-control @error('last_name') is-invalid @enderror" type="text"
                                        name="last_name" id="last_name" value="{{ old('last_name') }}" placeholder="Amay"
                                        required>
                                    @error('last_name')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>E-mail</label>
                                    <input class="form-control @error('email') is-invalid @enderror" type="email"
                                        name="email" id="email" value="{{ old('email') }}"
                                        placeholder="osw@gmail.com" required>
                                    @error('email')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Mobile No</label>
                                    <input class="form-control @error('mobile') is-invalid @enderror" type="tel"
                                        name="mobile" id="mobile" value="{{ old('mobile') }}"
                                        placeholder="+111 222 333" required>
                                    @error('mobile')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Address Line 1</label>
                                    <input class="form-control @error('address_line_1') is-invalid @enderror" type="text"
                                        name="address_line_1" id="address_line_1" value="{{ old('address_line_1') }}"
                                        placeholder="House Number, Street Name" required>
                                    @error('address_line_1')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Address Line 2</label>
                                    <input class="form-control @error('address_line_2') is-invalid @enderror"
                                        type="text" name="address_line_2" id="address_line_2"
                                        value="{{ old('address_line_2') }}"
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
                                                {{ old('country', 'United Kingdom') == $c->name ? 'selected' : '' }}>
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
                                        name="city" id="city" value="{{ old('city') }}"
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
                                                {{ old('county') == $s->name ? 'selected' : '' }}>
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
                                        name="county_text" id="county_text" value="{{ old('county_text') }}"
                                        placeholder="County / State">
                                    @error('county_text')
                                        <p class="text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Postcode /ZIP + loader --}}
                                <div class="col-md-6 form-group">
                                    <label>ZIP / Postcode</label>
                                    <div class="input-group">
                                        <input class="form-control @error('postcode') is-invalid @enderror"
                                            type="text" name="postcode" id="postcode" value="{{ old('postcode') }}"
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
                                <div class="col-md-12 text-left mt-2">
                                    <button class="btn btn-primary font-weight-bold px-4" type="submit">Add
                                        Address</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-secondary mb-5">
                    <div class="card-header bg-secondary border-0">
                        <h4 class="font-weight-semi-bold m-0">Order Total</h4>
                    </div>
                    <div class="card-body">
                        <h5 class="font-weight-medium mb-3">Products</h5>
                        {{-- Products rows (same structure as ajax_cart_items.blade.php) --}}
                        @forelse ($cart['items'] ?? [] as $item)
                            <div class="d-flex justify-content-between">
                                <p>{{ $item['product_name'] ?? '' }}<br><small class="text-muted">Size:
                                        {{ $item['size'] ?? '' }}
                                        &times; {{ $item['qty'] ?? 1 }}</small></p>
                                <p>{!! formatCurrency($item['line_total'] ?? ($item['unit_price'] ?? 0) * ($item['qty'] ?? 1)) !!}</p>
                            </div>
                        @empty
                            <div class="text-muted">No products in cart</div>
                        @endforelse
                        <hr class="mt-0">

                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="font-weight-medium">Subtotal</h6>
                            <h6 class="font-weight-medium">{!! formatCurrency($cart['subtotal_numeric'] ?? 0) !!}</h6>
                        </div>

                        @if (($cart['discount'] ?? 0) > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="font-weight-medium text-success">Coupon Discount</h6>
                                <h6 class="font-weight-medium text-success">-{!! formatCurrency($cart['discount'] ?? 0) !!}</h6>
                            </div>
                        @endif

                        @if (($cart['wallet_discount'] ?? 0) > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="font-weight-medium text-info">Wallet Credit</h6>
                                <h6 class="font-weight-medium text-info">-{!! formatCurrency($cart['wallet_discount'] ?? 0) !!}</h6>
                            </div>
                        @endif

                        {{-- IVA/TAX Display --}}
                        @if (($cart['tax_amount'] ?? 0) > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="font-weight-medium text-warning">IVA ({{ $cart['tax_rate'] ?? 21 }}%)</h6>
                                <h6 class="font-weight-medium text-warning">{!! formatCurrency($cart['tax_amount'] ?? 0) !!}</h6>
                            </div>
                        @endif

                        {{-- If you calculate shipping earlier, show it --}}
                        @if (isset($cart['shipping']))
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="font-weight-medium">Shipping</h6>
                                <h6 class="font-weight-medium">{!! formatCurrency($cart['shipping'] ?? 0) !!}</h6>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer border-secondary bg-transparent">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-bold">Total</h5>
                            <h5 class="font-weight-bold">{!! formatCurrency($cart['total_numeric'] ?? 0) !!}</h5>
                        </div>
                    </div>
                </div>

                <div class="card border-secondary mb-5">
                    <div class="card-header bg-secondary border-0">
                        <h4 class="font-weight-semi-bold m-0">Payment Methods</h4>
                    </div>
                    <form action="{{ route('user.checkout.place.order') }}" method="post" id="checkoutPlaceOrderForm"
                        novalidate>
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment_method"
                                        id="paypal" value="paypal" checked>
                                    <label class="custom-control-label" for="paypal">Paypal</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment_method"
                                        id="banktransfer" value="banktransfer">
                                    <label class="custom-control-label" for="banktransfer">Bank Transfer</label>
                                </div>
                            </div>
                            {{-- NEW: Cash on Delivery (COD) --}}
                            <div class="form-group">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment_method"
                                        id="cod" value="cod">
                                    <label class="custom-control-label" for="cod">Cash on Delivery (COD)</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment_method"
                                        id="stripe" value="stripe">
                                    <label class="custom-control-label" for="stripe">Credit / Debit Card (Stripe)</label>
                                </div>
                            </div>

                            <div id="stripe-card-section" class="mb-3" style="display:none">
                                <label class="form-label">Card Details</label>
                                <div id="card-element" style="padding:12px;border:1px solid #ddd;border-radius:6px;background:#fff"></div>
                                <div id="card-errors" class="text-danger mt-2" role="alert"></div>
                            </div>
                            <div id="paypal-button-section" class="mb-3" style="display:none">
                                <label class="form-label">Pay with PayPal</label>
                                <div id="paypal-button-container"></div>
                                <div id="paypal-errors" class="text-danger mt-2" role="alert"></div>
                            </div>
                            <input type="hidden" name="address_id" id="selected_address_input"
                                value="{{ old('address_id') }}">
                        </div>
                        <div class="card-footer border-secondary bg-transparent">
                            <button class="btn btn-lg btn-block btn-primary font-weight-bold my-3 py-3"
                                type="submit">Place Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('front/js/checkout.js') }}"></script>
    <script>
        // Pasar datos de PHP a JavaScript
        window.checkoutData = {
            newAddressId: {{ session('new_address_id') ?? 'null' }},
            successMessage: "{{ session('success') }}",
            errorMessage: "{{ session('error') }}",
            cartTotal: {{ $cart['total_numeric'] ?? 0 }},
            payOrderId: {{ request()->query('pay_order_id') ? request()->query('pay_order_id') : 'null' }},
            walletBalance: {{ $walletBalance ?? 0 }}
        };
    </script>
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        let paypalConfig = null;
        let paypalButtons = null
        fetch('{{ route("paypal.config") }}')
        .then(resp => resp.json())
        .then(config => {
            paypalConfig = config;
            const script = document.createElement('script');
            script.src = `https://www.paypal.com/sdk/js?client-id=${config.clientId}&currency=${config.currency}&components=buttons`;
            document.head.appendChild(script);
            script.onload = () => {
                console.log('PayPal SDK loaded');
            };
        })
        .catch(err => console.error('Failed to load PayPal config', err));
    </script>
    <script>
        (function(){
            const form = document.getElementById('checkoutPlaceOrderForm');
            const stripeRadio = document.getElementById('stripe');
            const paypalRadio = document.getElementById('paypal');
            const cardSection = document.getElementById('stripe-card-section');
            const paypalSection = document.getElementById('paypal-button-section');
            const placeOrderBtn = form.querySelector('button[type="submit"]');
            let stripe = null;
            let card = null;

            function updatePaymentSections(){
                if (stripeRadio.checked) {
                    cardSection.style.display = 'block';
                    if (paypalSection) paypalSection.style.display = 'none';
                    document.getElementById('paypal-button-container').innerHTML = '';
                } else if (paypalRadio && paypalRadio.checked) {
                    cardSection.style.display = 'none';
                    if (paypalSection) paypalSection.style.display = 'block';
                } else {
                    cardSection.style.display = 'none';
                    if (paypalSection) paypalSection.style.display = 'none';
                    document.getElementById('paypal-button-container').innerHTML = '';
                }
            }

            // Toggle payment sections when selecting payment method
            document.querySelectorAll('input[name="payment_method"]').forEach(function(r){
                r.addEventListener('change', function(){
                    updatePaymentSections();
                });
            });

            // Initialize Stripe when user selects Stripe option for the first time
            stripeRadio.addEventListener('change', async function(){
                if (!stripeRadio.checked) return;

                if (!stripe) {
                    try {
                        const resp = await fetch('{{ route('stripe.key') }}');
                        const json = await resp.json();
                        const publishableKey = json.publishableKey;
                        if (!publishableKey) throw new Error('Publishable key not configured');
                        stripe = Stripe(publishableKey);
                        const elements = stripe.elements();
                        card = elements.create('card');
                        card.mount('#card-element');
                        card.on('change', function(event){
                            const displayError = document.getElementById('card-errors');
                            if (event.error) displayError.textContent = event.error.message;
                            else displayError.textContent = '';
                        });
                    } catch (err) {
                        console.error(err);
                        alert('Stripe initialization error: ' + err.message);
                        stripeRadio.checked = false;
                    }
                }
            });

            // Initialize PayPal when user selects PayPal option
            paypalRadio.addEventListener('change', function(){
                if (!paypalRadio.checked) return;

                if (!window.paypal) {
                    alert('PayPal SDK not loaded yet. Please wait and try again.');
                    paypalRadio.checked = false;
                    updatePaymentSections();
                    return;
                }

                if (!paypalConfig) {
                    alert('PayPal configuration not loaded.');
                    paypalRadio.checked = false;
                    updatePaymentSections();
                    return;
                }

                // Render PayPal buttons
                paypalButtons = window.paypal.Buttons({
                    createOrder: async () => {
                        const resp = await fetch('{{ route("paypal.create") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ amount: window.checkoutData.cartTotal, currency: paypalConfig.currency })
                        });
                        const data = await resp.json();
                        if (!resp.ok) throw new Error(data.error || 'Failed to create PayPal order');
                        return data.id;
                    },
                    onApprove: async (data) => {
                        placeOrderBtn.disabled = true;
                        placeOrderBtn.innerHTML = '<span class="form-loader"></span> Processing...';

                        try {
                            const resp = await fetch('{{ route("paypal.capture") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                },
                                body: JSON.stringify({ paypal_order_id: data.orderID })
                            });
                            const captureData = await resp.json();
                            if (!resp.ok) throw new Error(captureData.error || 'Capture failed');

                            // Success, submit the form
                            const inputMethod = document.createElement('input');
                            inputMethod.type = 'hidden';
                            inputMethod.name = 'payment_method';
                            inputMethod.value = 'paypal';
                            form.appendChild(inputMethod);

                            const inputOrder = document.createElement('input');
                            inputOrder.type = 'hidden';
                            inputOrder.name = 'paypal_order_id';
                            inputOrder.value = data.orderID;
                            form.appendChild(inputOrder);

                            form.submit();
                        } catch (err) {
                            console.error(err);
                            document.getElementById('paypal-errors').textContent = err.message || 'PayPal capture failed';
                            placeOrderBtn.disabled = false;
                            placeOrderBtn.innerHTML = 'Place Order';
                        }
                    },
                    onError: (err) => {
                        console.error(err);
                        document.getElementById('paypal-errors').textContent = 'PayPal payment failed';
                    }
                });
                paypalButtons.render('#paypal-button-container');
            });

            // If we came to checkout to pay an existing order, auto-select Stripe option
            if (window.checkoutData.payOrderId) {
                stripeRadio.checked = true;
                // trigger change handlers to show card section and initialize Stripe
                const evt = new Event('change');
                stripeRadio.dispatchEvent(evt);
            }

            // Intercept form submit when Stripe is selected
            form.addEventListener('submit', async function(e){
                if (paypalRadio && paypalRadio.checked) {
                    e.preventDefault();
                    alert('Please complete the payment using the PayPal button.');
                    return;
                }

                if (!stripeRadio.checked) return; // let server handle other methods
                e.preventDefault();

                // Basic validation: address selected
                const addressInput = document.getElementById('selected_address_input');
                if (!addressInput.value) {
                    alert('Please select a delivery address before placing the order.');
                    return;
                }

                placeOrderBtn.disabled = true;
                const originalText = placeOrderBtn.innerHTML;
                placeOrderBtn.innerHTML = '<span class="form-loader"></span> Processing...';

                try {
                    // Create PaymentIntent on server
                    const resp = await fetch('{{ route('stripe.create') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ amount: window.checkoutData.cartTotal, currency: '{{ strtoupper(config('app.currency') ?? 'USD') }}' })
                    });
                    const data = await resp.json();
                    if (!resp.ok) throw new Error(data.error || 'Failed to initialize payment');

                    const clientSecret = data.clientSecret;

                    // Confirm Card Payment
                    const result = await stripe.confirmCardPayment(clientSecret, {
                        payment_method: {
                            card: card,
                            billing_details: {
                                name: document.querySelector('input[name="first_name"]').value || 'Customer'
                            }
                        }
                    });

                    if (result.error) {
                        // Show error to customer
                        document.getElementById('card-errors').textContent = result.error.message;
                        placeOrderBtn.disabled = false;
                        placeOrderBtn.innerHTML = originalText;
                        return;
                    }

                    if (result.paymentIntent && result.paymentIntent.status === 'succeeded') {
                        const paymentIntentId = result.paymentIntent.id;

                        // If we're paying an existing order, call the specific endpoint
                        if (window.checkoutData.payOrderId) {
                            try {
                                const payResp = await fetch('/user/orders/' + window.checkoutData.payOrderId + '/pay', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    },
                                    body: JSON.stringify({ payment_intent_id: paymentIntentId })
                                });

                                const pr = await payResp.json();
                                if (!payResp.ok) throw new Error(pr.error || 'Failed to mark order paid');

                                // Redirect to confirmation page for that order
                                window.location.href = '/user/order/confirmation/' + pr.order_id;
                                return;
                            } catch (err) {
                                console.error('Order pay error', err);
                                alert('Error finalizing payment: ' + (err.message || 'Unknown'));
                                placeOrderBtn.disabled = false;
                                placeOrderBtn.innerHTML = originalText;
                                return;
                            }
                        }

                        // Otherwise submit the normal checkout form to create an order
                        const inputMethod = document.createElement('input');
                        inputMethod.type = 'hidden';
                        inputMethod.name = 'payment_method';
                        inputMethod.value = 'stripe';
                        form.appendChild(inputMethod);

                        const inputIntent = document.createElement('input');
                        inputIntent.type = 'hidden';
                        inputIntent.name = 'payment_intent_id';
                        inputIntent.value = paymentIntentId;
                        form.appendChild(inputIntent);

                        form.submit();
                        return;
                    }

                    throw new Error('Payment not completed');
                } catch (err) {
                    console.error(err);
                    alert('Payment error: ' + (err.message || 'Unknown error'));
                    placeOrderBtn.disabled = false;
                    placeOrderBtn.innerHTML = originalText;
                }
            });
        })();
    </script>
@endsection
