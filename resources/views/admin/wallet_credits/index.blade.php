@extends('admin.layout.layout')
@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1833a8;
            --secondary: #f59e0b;
            --success: #06d6a0;
            --danger: #ef476f;
            --warning: #ffd166;
            --dark: #212529;
            --light: #f8f9fa;
            --gray: #6c757d;
            --gray-light: #e9ecef;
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
            background: linear-gradient(135deg, #1e40af 0%, #f59e0b 100%);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 20px 25px;
            border: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            overflow-x: auto;
        }

        .btn {
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e40af, #f59e0b);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 64, 175, 0.4);
            background: linear-gradient(135deg, #1833a8, #e69c00);
            color: white;
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 0.85rem;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef476f, #ff5a7f);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #ff5a7f, #ff708d);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 71, 111, 0.4);
            color: white;
        }

        .table {
            color: white;
            margin-bottom: 0;
            background: transparent;
        }

        .table thead th {
            border-bottom: 2px solid rgba(30, 64, 175, 0.3);
            background: rgba(30, 64, 175, 0.15) !important;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border: none;
        }

        .table tbody {
            background: transparent;
        }

        .table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
            background: transparent !important;
        }

        .table tbody tr:hover {
            background: rgba(30, 64, 175, 0.1) !important;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            color: rgba(255, 255, 255, 0.9);
            background: transparent !important;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .table th {
            background: transparent !important;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #06d6a0, #04a87a) !important;
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, #ef476f, #ff5a7f) !important;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #ffd166, #ffba33) !important;
            color: #1a1a1a !important;
        }

        .badge.bg-secondary {
            background: rgba(255, 255, 255, 0.2) !important;
        }

        .text-success {
            color: #06d6a0 !important;
        }

        .text-danger {
            color: #ef476f !important;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        .fw-bold {
            font-weight: 600 !important;
        }

        /* Status toggle */
        .update-wallet-credit-status {
            font-size: 1.4rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .update-wallet-credit-status:hover {
            transform: scale(1.2);
            filter: drop-shadow(0 0 8px rgba(30, 64, 175, 0.6));
        }

        /* DataTables styling */
        .dataTables_info,
        .dataTables_length,
        .dataTables_paginate {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        .dataTables_paginate .paginate_button {
            color: rgba(255, 255, 255, 0.7) !important;
            border: 1px solid rgba(30, 64, 175, 0.3) !important;
            background: rgba(30, 64, 175, 0.1) !important;
            border-radius: 6px !important;
            margin: 0 4px !important;
        }

        .dataTables_paginate .paginate_button:hover,
        .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #1e40af, #f59e0b) !important;
            color: white !important;
            border-color: #1e40af !important;
        }
    </style>

    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">
                            <i class="fas fa-wallet me-2"></i>Wallet Credits Management
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Wallet Credits</li>
                        </ol>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-coins me-2"></i>All Credits
                                </h3>
                                @if ($walletCreditsModule['edit_access'] == 1 || $walletCreditsModule['full_access'] == 1)
                                    <a href="{{ route('wallet-credits.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Add Credit
                                    </a>
                                @endif
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="wallet_credits" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>
                                                <i class="fas fa-hashtag me-1"></i>ID
                                            </th>
                                            <th>
                                                <i class="fas fa-user me-1"></i>User
                                            </th>
                                            <th>
                                                <i class="fas fa-dollar-sign me-1"></i>Amount
                                            </th>
                                            <th>
                                                <i class="fas fa-balance-scale me-1"></i>Balance
                                            </th>
                                            <th>
                                                <i class="fas fa-calendar me-1"></i>Expire At
                                            </th>
                                            <th>
                                                <i class="fas fa-comment me-1"></i>Reason
                                            </th>
                                            <th>
                                                <i class="fas fa-user-tie me-1"></i>Added By
                                            </th>
                                            <th>
                                                <i class="fas fa-toggle-on me-1"></i>Status
                                            </th>
                                            <th>
                                                <i class="fas fa-clock me-1"></i>Created At
                                            </th>
                                            <th>
                                                <i class="fas fa-cog me-1"></i>Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($credits as $credit)
                                            @php
                                                $userBalance = $userBalances[$credit->user_id] ?? 0;
                                            @endphp
                                            <tr>
                                                <td>{{ $credit->id }}</td>
                                                <td>
                                                    @if ($credit->user)
                                                        <strong>{{ $credit->user->name }}</strong><br>
                                                        <small style="color: rgba(255, 255, 255, 0.6);">{{ $credit->user->email }}</small>
                                                    @else
                                                        <span style="color: rgba(255, 255, 255, 0.5);">User Deleted</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span
                                                        class="{{ $credit->amount < 0 ? 'text-danger' : 'text-success' }}">
                                                        <strong>${{ number_format(abs($credit->amount), 2) }}</strong>
                                                        <br>
                                                        <small>{{ $credit->amount < 0 ? '(Debit)' : '(Credit)' }}</small>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span
                                                        class="{{ $userBalance >= 0 ? 'text-success' : 'text-danger' }} fw-bold">
                                                        ${{ number_format($userBalance, 2) }}
                                                    </span>
                                                    <br>
                                                    @if ($userBalance < 0)
                                                        <span class="badge bg-danger">Negative</span>
                                                    @elseif($userBalance == 0)
                                                        <span class="badge bg-secondary">Zero</span>
                                                    @else
                                                        <span class="badge bg-success">Positive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($credit->expire_at)
                                                        <strong>{{ \Carbon\Carbon::parse($credit->expire_at)->format('M d, Y') }}</strong>
                                                        <br>
                                                        @if ($credit->expire_at < now())
                                                            <span class="badge bg-danger">Expired</span>
                                                        @elseif($credit->expire_at < now()->addDays(7))
                                                            <span class="badge bg-warning">Expiring Soon</span>
                                                        @else
                                                            <span class="badge bg-success" style="background: rgba(6, 214, 160, 0.3) !important;">Valid</span>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">No Expiration</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <small>{{ $credit->reason ?? 'N/A' }}</small>
                                                </td>
                                                <td>
                                                    @if ($credit->addedBy)
                                                        <small>{{ $credit->addedBy->name ?? 'Admin' }}</small>
                                                    @else
                                                        <small style="color: rgba(255, 255, 255, 0.5);">System</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($walletCreditsModule['edit_access'] == 1 || $walletCreditsModule['full_access'] == 1)
                                                        <a href="javascript:void(0)" class="update-wallet-credit-status"
                                                            id="wallet-credit-{{ $credit->id }}"
                                                            data-id="{{ $credit->id }}"
                                                            title="{{ $credit->is_active ? 'Click to deactivate' : 'Click to activate' }}">
                                                            <i class="fa fa-toggle-{{ $credit->is_active ? 'on' : 'off' }}"
                                                                style="color: {{ $credit->is_active ? '#1e40af' : 'rgba(255, 255, 255, 0.4)' }}"
                                                                data-status="{{ $credit->is_active ? 'Active' : 'Inactive' }}"></i>
                                                        </a>
                                                    @else
                                                        <i class="fa fa-toggle-{{ $credit->is_active ? 'on' : 'off' }}"
                                                            style="color: {{ $credit->is_active ? '#1e40af' : 'rgba(255, 255, 255, 0.4)' }}"></i>
                                                    @endif
                                                </td>
                                                <td>
                                                    <small>{{ $credit->created_at->format('M d, Y H:i') }}</small>
                                                </td>
                                                <td>
                                                    <div style="display: flex; gap: 8px;">
                                                        @if ($walletCreditsModule['edit_access'] == 1 || $walletCreditsModule['full_access'] == 1)
                                                            <a href="{{ route('wallet-credits.edit', $credit->id) }}"
                                                                class="btn btn-sm btn-primary" title="Edit Credit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @endif
                                                        @if ($walletCreditsModule['full_access'] == 1)
                                                            <form action="{{ route('wallet-credits.destroy', $credit->id) }}"
                                                                method="POST" class="d-inline delete-wallet-credit-form">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                    class="btn btn-danger btn-sm delete-wallet-credit-btn"
                                                                    data-id="{{ $credit->id }}"
                                                                    data-amount="{{ number_format($credit->amount, 2) }}"
                                                                    data-user="{{ $credit->user->name }}"
                                                                    data-created="{{ $credit->created_at->format('d/m/Y') }}" 
                                                                    title="Delete Credit">
                                                                    <i class="fas fa-trash"></i> 
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </main>
@endsection

@section('scripts')
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#wallet-credits').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "order": [
                    [0, 'desc']
                ] // Order by ID descending
            });

            // Update wallet credit status
            $('.update-wallet-credit-status').on('click', function() {
                var walletCreditId = $(this).data('id');
                var currentStatus = $(this).find('i').data('status');
                var newStatus = (currentStatus === 'Active') ? 'Inactive' : 'Active';

                if (confirm('Are you sure you want to ' + newStatus.toLowerCase() +
                        ' this wallet credit?')) {
                    $.ajax({
                        type: 'POST',
                        url: '{{ url('admin/update-wallet-credit-status') }}',
                        data: {
                            wallet_credit_id: walletCreditId,
                            status: newStatus,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                // Update icon and status
                                var icon = $('#wallet-credit-' + walletCreditId).find('i');
                                icon.toggleClass('fa-toggle-on fa-toggle-off');
                                icon.data('status', newStatus);

                                // Update color
                                if (newStatus === 'Active') {
                                    icon.css('color', '#3f6ed3');
                                } else {
                                    icon.css('color', 'grey');
                                }

                                // Show success message
                                alert('Wallet credit status updated successfully!');
                            }
                        },
                        error: function() {
                            alert('Error updating wallet credit status!');
                        }
                    });
                }
            });


        });
        document.addEventListener('DOMContentLoaded', function() {
            // Manejar eliminación con SweetAlert
            const deleteButtons = document.querySelectorAll('.delete-wallet-credit-btn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const creditId = this.getAttribute('data-id');
                    const amount = this.getAttribute('data-amount');
                    const userName = this.getAttribute('data-user');
                    const createdDate = this.getAttribute('data-created');
                    const form = this.closest('.delete-wallet-credit-form');

                    Swal.fire({
                        title: '¿Estás seguro?',
                        html: `
                    <div class="text-start">
                        <p>Vas a eliminar el siguiente crédito:</p>
                        <ul class="list-unstyled">
                            <li><strong>Usuario:</strong> ${userName}</li>
                            <li><strong>Monto:</strong> $${amount}</li>
                            <li><strong>Fecha:</strong> ${createdDate}</li>
                        </ul>
                        <p class="text-danger mt-2"><strong>Esta acción no se puede deshacer.</strong></p>
                    </div>
                `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            cancelButton: 'btn btn-secondary'
                        },
                        buttonsStyling: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Mostrar loading en el botón
                            const originalText = button.innerHTML;
                            button.innerHTML =
                                '<i class="fas fa-spinner fa-spin"></i> Eliminando...';
                            button.disabled = true;

                            // Enviar el formulario
                            form.submit();
                        }
                    });
                });
            });

            // Mostrar mensajes de éxito/error con SweetAlert
            @if (session('success_message'))
                Swal.fire({
                    title: '¡Éxito!',
                    text: '{{ session('success_message') }}',
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Aceptar'
                });
            @endif

            @if (session('error_message'))
                Swal.fire({
                    title: 'Error',
                    text: '{{ session('error_message') }}',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Aceptar'
                });
            @endif
        });

        function showAlert(type, message) {
            // Usar tu sistema de alertas existente o crear uno simple
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

            // Insertar al inicio del contenido
            const container = document.querySelector('.container-fluid') || document.querySelector('.container');
            if (container) {
                container.insertAdjacentHTML('afterbegin', alertHtml);

                // Auto-remover después de 5 segundos
                setTimeout(() => {
                    const alert = document.querySelector('.alert');
                    if (alert) alert.remove();
                }, 5000);
            }
        }
    </script>
@endsection
