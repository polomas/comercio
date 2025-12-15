@extends('front.layout.layout')
@section('content')
    <!-- Wallet Credit Section -->
    <div class="card border-info mb-5">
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

            <form id="applyWalletForm">
                <div class="input-group">
                    <input type="text" class="form-control" id="wallet_amount" name="wallet_amount"
                        placeholder="Enter amount to use" pattern="^\d+(\.\d{1,2})?$">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-check me-1"></i>Apply
                    </button>
                </div>
            </form>

            <div class="mt-2">
                <button id="applyMaxWallet" class="btn btn-outline-primary btn-sm me-2">
                    <i class="fas fa-bolt me-1"></i>Use Maximum
                </button>
                <button id="removeWalletBtn" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-times me-1"></i>Remove
                </button>
            </div>

            <div id="wallet-msg" class="mt-2"></div>

            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Use your wallet credit to pay for this order. Wallet credit will be applied after coupon discounts.
            </small>
        </div>
    </div>
@endsection
