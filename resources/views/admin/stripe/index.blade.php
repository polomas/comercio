@extends('admin.layout.layout')
@section('content')
    <style>
        :root {
            --primary: #6772e5;
            --primary-dark: #5469d4;
            --secondary: #b794f6;
            --success: #48bb78;
            --danger: #f56565;
            --warning: #ed8936;
            --info: #4299e1;
            --dark: #2d3748;
            --light: #f7fafc;
            --gray: #718096;
            --gray-light: #e2e8f0;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        .app-content-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius);
            padding: 25px 30px;
            box-shadow: var(--box-shadow);
            border: 1px solid rgba(255, 255, 255, 0.15);
            margin-bottom: 30px;
        }

        .app-content-header h3 {
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .breadcrumb {
            background: transparent;
            margin: 0;
        }

        .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: white;
        }

        .breadcrumb-item.active {
            color: rgba(255, 255, 255, 0.6);
        }

        .app-content {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: none;
            background: transparent;
            margin-bottom: 30px;
        }

        .card-header {
            background: linear-gradient(135deg, #6772e5 0%, #b794f6 100%);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 20px 25px;
            border: none;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.3rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body {
            padding: 30px;
            background: transparent;
        }

        .card-footer {
            background: rgba(255, 255, 255, 0.05);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 15px 25px;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
        }

        .btn {
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6772e5, #b794f6);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(103, 114, 229, 0.4);
            background: linear-gradient(135deg, #5469d4, #9f7aea);
            color: white;
        }

        .btn-danger {
            background: rgba(245, 101, 101, 0.8);
            color: white;
            border: 1px solid rgba(245, 101, 101, 0.3);
        }

        .btn-danger:hover {
            background: rgba(245, 101, 101, 1);
            border-color: #f56565;
            color: white;
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 0.85rem;
        }

        .alert {
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            padding: 15px 20px;
            margin-bottom: 20px;
            color: white;
        }

        .alert-success {
            background: rgba(72, 187, 120, 0.15);
            border-color: rgba(72, 187, 120, 0.3);
        }

        .alert-danger {
            background: rgba(245, 101, 101, 0.15);
            border-color: rgba(245, 101, 101, 0.3);
        }

        .alert-light {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .btn-close {
            background: rgba(255, 255, 255, 0.3);
            filter: brightness(0) invert(1);
        }

        .btn-close:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .info-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .info-box:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
        }

        .info-box-icon {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 15px;
        }

        .info-box-content {
            flex: 1;
        }

        .info-box-text {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.875rem;
            margin-bottom: 5px;
        }

        .info-box-number {
            color: white;
            font-weight: 600;
            font-size: 1rem;
        }

        .table {
            color: white;
            margin-bottom: 0;
            background: transparent;
        }

        .table td {
            padding: 8px 12px;
            vertical-align: middle;
            color: rgba(255, 255, 255, 0.9);
            background: transparent;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table strong {
            color: white;
        }

        .code {
            background: rgba(0, 0, 0, 0.3);
            color: #48bb78;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.875rem;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.6) !important;
        }

        .bg-light {
            background: rgba(0, 0, 0, 0.6) !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .bg-info {
            background: rgba(66, 153, 225, 0.1) !important;
            border: 1px solid rgba(66, 153, 225, 0.3);
        }

        .bg-opacity-10 {
            background: rgba(66, 153, 225, 0.1) !important;
        }

        .border-info {
            border-color: rgba(66, 153, 225, 0.3) !important;
        }

        .badge {
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge.bg-success {
            background: #48bb78 !important;
            color: white;
        }

        .badge.bg-danger {
            background: #f56565 !important;
            color: white;
        }

        .btn-link {
            color: #6772e5;
            text-decoration: none;
        }

        .btn-link:hover {
            color: #b794f6;
            text-decoration: underline;
        }

        .small {
            font-size: 0.875rem;
        }

        .mt-3 {
            margin-top: 1rem;
        }

        .py-5 {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        .mt-2 {
            margin-top: 0.5rem;
        }

        .mb-2 {
            margin-bottom: 0.5rem;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .d-flex {
            display: flex;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        .bg-light .card-body {
            color: rgba(255, 255, 255, 0.9);
        }

        .bg-light .card-body h6 {
            color: #ffffff;
        }

        .bg-light .card-body strong {
            color: #ffffff;
        }

        .bg-light .card-body code {
            background: rgba(0, 0, 0, 0.3);
            color: #ffffff;
        }
    </style>

    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">
                            <i class="fab fa-stripe me-2"></i>{{ __('Stripe Payment Settings') }}
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active"><a href="#">{{ __('Stripe Settings') }}</a></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                @if (Session::has('success_message'))
                    <div class="alert alert-success alert-dismissable fade show">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Success!</strong> {{ Session::get('success_message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (Session::has('error_message'))
                    <div class="alert alert-danger alert-dismissable fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Error!</strong> {{ Session::get('error_message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-credit-card me-2"></i>Stripe Configuration Status
                                </h3>
                            </div>
                            <div class="card-body">
                                @if($setting)
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-info">
                                                    <i class="fas fa-key"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Publishable Key</span>
                                                    <span class="info-box-number">{{ $setting->publishable_key ? '✓ Configured' : '✗ Not Set' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-warning">
                                                    <i class="fas fa-lock"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Secret Key</span>
                                                    <span class="info-box-number">{{ $setting->secret_key ? '✓ Configured' : '✗ Not Set' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-secondary">
                                                    <i class="fas fa-webhook"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Webhook Secret</span>
                                                    <span class="info-box-number">{{ $setting->webhook_secret ? '✓ Configured' : '✗ Not Set' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-box">
                                                <span class="info-box-icon {{ $setting->status ? 'bg-success' : 'bg-danger' }}">
                                                    <i class="fas fa-toggle-{{ $setting->status ? 'on' : 'off' }}"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Status</span>
                                                    <span class="info-box-number">{{ $setting->status ? '✓ Active' : '✗ Inactive' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="alert alert-light border">
                                        <h6 class="mb-2"><i class="fas fa-info-circle me-2"></i>Configuration Details</h6>
                                        <table class="table table-sm mb-0">
                                            <tr>
                                                <td><strong>Publishable Key:</strong></td>
                                                <td>
                                                    <code class="code" style="word-break: break-all;">{{ Str::limit($setting->publishable_key, 40) }}...</code>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Secret Key:</strong></td>
                                                <td>
                                                    <code class="code">••••••••••••••••{{ Str::limit(substr($setting->secret_key, -8), 8) }}</code>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Webhook Secret:</strong></td>
                                                <td>
                                                    <code class="code">{{ $setting->webhook_secret ? '••••••••••••••••' : 'Not set' }}</code>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Last Updated:</strong></td>
                                                <td>{{ $setting->updated_at->format('M d, Y H:i:s') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #ed8936;"></i>
                                        <h5 class="mt-3">No Settings Found</h5>
                                        <p class="text-muted">Stripe integration is not yet configured. Create a new settings entry to get started.</p>
                                        <a href="{{ url('admin/stripe-settings/create') }}" class="btn btn-primary mt-2">
                                            <i class="fas fa-plus me-2"></i>Create Now
                                        </a>
                                    </div>
                                @endif
                            </div>

                            @if($setting)
                                <div class="card-footer d-flex gap-2">
                                    <a href="{{ url('admin/stripe-settings/'.$setting->id.'/edit') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $setting->id }})">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-lightbulb me-2"></i>Quick Guide
                                </h5>
                            </div>
                            <div class="card-body small text-white">
                                <h6>Getting Your Stripe Keys:</h6>
                                <ol>
                                    <li>Visit <a href="https://dashboard.stripe.com" target="_blank" class="btn-link">Stripe Dashboard</a></li>
                                    <li>Click <strong>Developers</strong> → <strong>API Keys</strong></li>
                                    <li>Copy <strong>Publishable Key</strong> and <strong>Secret Key</strong></li>
                                    <li>For webhooks, set up endpoint to <code class="code">{{ url('/stripe/webhook') }}</code></li>
                                </ol>

                                <hr>
                                <h6>Testing:</h6>
                                <p>Use test card numbers in test mode:</p>
                                <ul>
                                    <li><strong>Success:</strong> 4242 4242 4242 4242</li>
                                    <li><strong>Declined:</strong> 4000 0000 0000 0002</li>
                                    <li><strong>Exp:</strong> Any future date</li>
                                    <li><strong>CVC:</strong> Any 3 digits</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card mt-3 bg-info bg-opacity-10 border-info">
                            <div class="card-body">
                                <i class="fas fa-info-circle text-info me-2"></i>
                                <p class="small mb-0 text-white" style="color: rgba(0, 0, 0, 0.8);"><strong class="text-white" style="color: rgba(0, 0, 0, 0.9);">Status:</strong> Stripe payments are currently {!! $setting && $setting->status ? '<span class="badge bg-success">ENABLED</span>' : '<span class="badge bg-danger">DISABLED</span>' !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Glamorous Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: linear-gradient(135deg, #6772e5 0%, #b794f6 100%); color: white; border: none; border-radius: 20px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
                <div class="modal-header" style="border-bottom: 1px solid rgba(255, 255, 255, 0.2);">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle me-2" style="color: #ffd166;"></i>
                        Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div style="font-size: 4rem; margin-bottom: 20px;">
                        <i class="fas fa-trash-alt" style="color: #f56565;"></i>
                    </div>
                    <h4 style="margin-bottom: 15px;">Are you sure?</h4>
                    <p style="color: rgba(255, 255, 255, 0.8); margin-bottom: 0;">
                        This action cannot be undone. The Stripe settings will be permanently deleted.
                    </p>
                </div>
                <div class="modal-footer" style="border-top: 1px solid rgba(255, 255, 255, 0.2); justify-content: center;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.3); color: white;">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn" style="background: linear-gradient(135deg, #f56565, #e53e3e); border: none;">
                        <i class="fas fa-trash me-2"></i>Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(settingId) {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const confirmBtn = document.getElementById('confirmDeleteBtn');

            confirmBtn.onclick = function() {
                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `{{ url('admin/stripe-settings') }}/${settingId}`;
                form.style.display = 'none';

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';

                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';

                form.appendChild(csrf);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();

                modal.hide();
            };

            modal.show();
        }
    </script>
@endsection
