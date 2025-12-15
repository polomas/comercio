@extends('front.layout.layout')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Page Header Start -->
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 150px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Shopping Cart</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Shopping Cart</p>
            </div>
        </div>
    </div>

    <!-- Cart Start -->
    <div class="container-fluid pt-2">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                <table class="table table-bordered text-center mb-0">
                    <thead class="bg-secondary text-dark">
                        <tr>
                            <th>Products</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody id="cart-items-body" class="align-middle">
                        <tr>
                            <td colspan="5" class="text-center">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-4">
                <!-- Formulario Único para Cupón y Wallet -->
                <form id="applyDiscountForm" action="javascript:void(0);">
                    <div class="input-group mb-3">
                        <input type="text" name="discount_code" id="discount_code" class="form-control p-4"
                            placeholder="Enter coupon code or wallet amount" aria-label="Discount Code">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary" id="applyDiscountBtn">Apply</button>
                        </div>
                    </div>
                </form>

                <!-- Mensajes para ambos tipos -->
                <div id="discount-msg" class="mb-3"></div>

                <!-- Sección informativa del Wallet -->
                @auth
                    <div class="card border-info mb-3">
                        <div class="card-header bg-info text-white border-0">
                            <h4 class="font-weight-semi-bold m-0">
                                <i class="fas fa-wallet me-2"></i>Wallet Credit
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="font-weight-medium">Available Balance:</span>
                                <span class="font-weight-bold text-success" id="available-balance">$0.00</span>
                            </div>

                            <div class="mt-2">
                                <button id="applyMaxWallet" class="btn btn-outline-primary btn-sm me-2">
                                    <i class="fas fa-bolt me-1"></i>Use Maximum Balance
                                </button>
                                <button id="removeWalletBtn" class="btn btn-outline-danger btn-sm">
                                    <i class="fas fa-times me-1"></i>Remove Wallet
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card border-info mb-3">
                        <div class="card-header bg-info text-white border-0">
                            <h4 class="font-weight-semi-bold m-0">
                                <i class="fas fa-wallet me-2"></i>Wallet Credit
                                </h4>
                            </div>
                        <div class="card-body text-center">
                            <p class="text-muted mb-3">Please login to use your wallet credit</p>
                            <a href="{{ route('user.login') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                                </a>
                            </div>
                        </div>
                @endauth

                <!-- Resumen del Carrito -->
                <div id="cart-summary-container">
                    <div class="card border-secondary mb-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3 pt-1">
                                <h6 class="font-weight-medium">Subtotal</h6>
                                <h6 class="font-weight-medium">$0</h6>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h6 class="font-weight-medium">Discount</h6>
                                <h6 class="font-weight-medium">$0</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
