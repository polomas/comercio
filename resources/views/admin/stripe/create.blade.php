@extends('admin.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h3>Create Stripe Settings</h3>
                <a href="{{ url('admin/stripe-settings') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Stripe API Configuration</h5>
                    </div>
                    <form action="{{ url('admin/stripe-settings') }}" method="POST" class="card-body">
                        @csrf

                        <div class="mb-3">
                            <label for="publishable_key" class="form-label">Publishable Key <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('publishable_key') is-invalid @enderror" 
                                id="publishable_key" name="publishable_key" 
                                value="{{ old('publishable_key') }}" placeholder="pk_test_...">
                            @error('publishable_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Get from your Stripe Dashboard</small>
                        </div>

                        <div class="mb-3">
                            <label for="secret_key" class="form-label">Secret Key <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('secret_key') is-invalid @enderror" 
                                id="secret_key" name="secret_key" 
                                value="{{ old('secret_key') }}" placeholder="sk_test_...">
                            @error('secret_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Keep this secret and secure</small>
                        </div>

                        <div class="mb-3">
                            <label for="webhook_secret" class="form-label">Webhook Secret <span class="text-muted">(Optional)</span></label>
                            <input type="password" class="form-control @error('webhook_secret') is-invalid @enderror" 
                                id="webhook_secret" name="webhook_secret" 
                                value="{{ old('webhook_secret') }}" placeholder="whsec_...">
                            @error('webhook_secret')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">For webhook signature verification</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="status" name="status" 
                                    value="1" {{ old('status') ? 'checked' : '' }}>
                                <label class="form-check-label" for="status">
                                    <strong>Enable Stripe Payment Method</strong>
                                </label>
                            </div>
                            <small class="form-text text-muted d-block mt-2">When enabled, Stripe payment will be available on the frontend</small>
                        </div>

                        <div class="alert alert-info mt-3">
                            <i class="ph ph-info"></i> <strong>How to get your keys:</strong>
                            <ol class="mb-0">
                                <li>Log in to your <a href="https://dashboard.stripe.com" target="_blank">Stripe Dashboard</a></li>
                                <li>Navigate to Developers → API Keys</li>
                                <li>Copy your Publishable Key and Secret Key</li>
                                <li>For webhooks, go to Developers → Webhooks and create an endpoint</li>
                            </ol>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create Settings</button>
                            <a href="{{ url('admin/stripe-settings') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
