@extends('front.layout.layout')

@section('content')
<style>
    .pay-card {
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .pay-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 1.5rem 1rem;
        text-align: center;
        color: white;
    }
</style>

<div class="container-fluid bg-light mb-3 py-3">
    <div class="d-flex flex-column align-items-center justify-content-center">
        <h2 class="font-weight-bold text-primary mb-1">Pagar Pedido</h2>
        <div class="d-inline-flex">
            <p class="m-0 small"><a href="{{ url('/') }}" class="text-muted">Home</a></p>
            <p class="m-0 px-1 text-muted small">-</p>
            <p class="m-0 text-muted small">Pago con Tarjeta</p>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card pay-card">
                <div class="pay-header">
                    <h4 class="font-weight-bold mb-1">Pedido #{{ $order->id }}</h4>
                    <p class="mb-0">Total: <strong>{{ number_format($order->total, 2) }} {{ strtoupper($order->currency ?? 'USD') }}</strong></p>
                </div>
                
                <div class="card-body p-4">
                    <div id="payment-response" style="margin-bottom:1rem;padding:10px;border-radius:6px;display:none;" class="alert alert-danger"></div>
                    
                    <form id="payment-form">
                        <div class="form-group">
                            <label for="card-element" class="font-weight-bold">Información de Tarjeta</label>
                            <div id="card-element" style="padding:10px;border:1px solid #ddd;border-radius:6px;background:#fff;"></div>
                            <small class="form-text text-muted">Ingresa los datos de tu tarjeta de crédito o débito</small>
                        </div>
                        
                        <button type="submit" id="submit" class="btn btn-primary btn-block mt-3">
                            <i class="fas fa-lock mr-2"></i>Pagar {{ number_format($order->total, 2) }}
                        </button>
                        <a href="{{ route('user.orders.index') }}" class="btn btn-outline-secondary btn-block mt-2">
                            Cancelar
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
(async function(){
    const orderId = '{{ $order->id }}';
    const amount = '{{ $order->total }}';
    const currency = '{{ $order->currency ?? 'USD' }}';

    // Fetch publishable key
    const keyRes = await fetch('{{ route('stripe.key') }}');
    const keyJson = await keyRes.json();
    const publishableKey = keyJson.publishableKey;
    if(!publishableKey){
        document.getElementById('payment-response').innerText = 'Stripe no configurado.';
        return;
    }

    const stripe = Stripe(publishableKey);
    const elements = stripe.elements();
    const card = elements.create('card');
    card.mount('#card-element');

    const form = document.getElementById('payment-form');
    const responseEl = document.getElementById('payment-response');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        responseEl.innerText = '';
        document.getElementById('submit').disabled = true;

        // Create PaymentIntent on server
        const createRes = await fetch('{{ route('stripe.create') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ amount: amount, currency: currency, order_id: orderId })
        });
        const createJson = await createRes.json();
        if(createJson.error){
            responseEl.innerText = createJson.error;
            document.getElementById('submit').disabled = false;
            return;
        }

        const clientSecret = createJson.clientSecret;

        const {error, paymentIntent} = await stripe.confirmCardPayment(clientSecret, {
            payment_method: {
                card: card,
            }
        });

        if(error){
            responseEl.className = 'alert alert-danger';
            responseEl.innerText = error.message || 'Error al confirmar el pago.';
            responseEl.style.display = 'block';
            document.getElementById('submit').disabled = false;
            return;
        }

        if(paymentIntent && paymentIntent.status === 'succeeded'){
            // Notify server to mark order paid
            const payRes = await fetch('/user/orders/' + orderId + '/pay', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ payment_intent_id: paymentIntent.id })
            });
            const payJson = await payRes.json();
            if(payJson.status){
                // Show success alert
                responseEl.className = 'alert alert-success';
                responseEl.innerHTML = '<strong>¡Pago Exitoso!</strong><br>Tu pedido ha sido procesado correctamente. Redirigiendo...';
                responseEl.style.display = 'block';
                document.getElementById('submit').disabled = false;
                
                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = '/user/order/confirmation/' + orderId;
                }, 2000);
            } else {
                responseEl.className = 'alert alert-danger';
                responseEl.innerText = payJson.error || 'Error al registrar el pago en el servidor.';
                responseEl.style.display = 'block';
                document.getElementById('submit').disabled = false;
            }
        } else {
            responseEl.className = 'alert alert-warning';
            responseEl.innerText = 'Pago no finalizado. Estado: ' + (paymentIntent ? paymentIntent.status : 'unknown');
            responseEl.style.display = 'block';
            document.getElementById('submit').disabled = false;
        }
    });
})();
</script>
@endpush