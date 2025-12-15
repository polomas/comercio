<div class="card border-secondary mb-5">
    <div class="card-header bg-secondary border-0">
        <h4 class="font-weight-semi-bold m-0">Cart Summary</h4>
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3 pt-1">
            <h6 class="font-weight-medium">Subtotal</h6>
            <h6 class="font-weight-medium">${{ number_format($subtotal, 2) }}</h6>
        </div>

        @if ($discount > 0)
            <div class="d-flex justify-content-between mb-3">
                <h6 class="font-weight-medium text-success">Coupon Discount</h6>
                <h6 class="font-weight-medium text-success">-${{ number_format($discount, 2) }}</h6>
            </div>
        @endif

        @if (isset($wallet_discount) && $wallet_discount > 0)
            <div class="d-flex justify-content-between mb-3">
                <h6 class="font-weight-medium text-info">Wallet Credit</h6>
                <h6 class="font-weight-medium text-info">-${{ number_format($wallet_discount, 2) }}</h6>
            </div>
        @endif

        @php
            $baseTotal = $subtotal - $discount - ($wallet_discount ?? 0);
            $ivaRate = isset($tax_rate) ? $tax_rate : 15.0;
            $taxAmount = isset($tax_amount) ? $tax_amount : round($baseTotal * ($ivaRate / 100), 2);
        @endphp

        <div class="d-flex justify-content-between mb-3">
            <h6 class="font-weight-medium">IVA ({{ $ivaRate }}%)</h6>
            <h6 class="font-weight-medium text-warning">${{ number_format($taxAmount, 2) }}</h6>
        </div>
    </div>
    <div class="card-footer border-secondary bg-transparent">
        <div class="d-flex justify-content-between mt-2">
            <h5 class="font-weight-bold">Total</h5>
            <h5 class="font-weight-bold">
                ${{ number_format($subtotal - $discount - ($wallet_discount ?? 0) + $taxAmount, 2) }}
            </h5>
        </div>
      <a href="{{ route('user.checkout.index') }}" class="btn btn-block btn-primary my-3 py-3">Proceed To Checkout</a>
    </div>
</div>
