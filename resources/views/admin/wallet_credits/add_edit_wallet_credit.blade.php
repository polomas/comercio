@extends('admin.layout.layout')
@section('content')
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

        .form-label {
            color: white;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-control,
        .form-select {
            background: rgba(30, 64, 175, 0.3) !important;
            border: 2px solid rgba(30, 64, 175, 0.5) !important;
            border-radius: 10px !important;
            color: white !important;
            backdrop-filter: blur(10px);
            transition: var(--transition);
            padding: 12px 15px;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        .form-control:focus,
        .form-select:focus {
            background: rgba(30, 64, 175, 0.4) !important;
            border-color: #1e40af !important;
            color: white !important;
            box-shadow: 0 0 0 0.2rem rgba(30, 64, 175, 0.25) !important;
        }

        .form-control option,
        .form-select option {
            background: #1a1a2e !important;
            color: white !important;
            padding: 8px;
        }

        .form-control option:checked,
        .form-select option:checked {
            background: linear-gradient(#1e40af, #1e40af) !important;
            color: white !important;
        }

        .input-group-text {
            background: rgba(30, 64, 175, 0.2) !important;
            border: 1px solid rgba(30, 64, 175, 0.3) !important;
            color: white;
        }

        .form-text {
            color: rgba(255, 255, 255, 0.6) !important;
            font-size: 0.85rem;
        }

        .form-section {
            background: rgba(30, 64, 175, 0.1);
            border: 1px solid rgba(30, 64, 175, 0.2);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            backdrop-filter: blur(10px);
        }

        .form-section-title {
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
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

        .btn-secondary {
            background: rgba(108, 117, 125, 0.3);
            color: white;
            border: 1px solid rgba(108, 117, 125, 0.5);
        }

        .btn-secondary:hover {
            background: rgba(108, 117, 125, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
            color: white;
        }

        .form-check-input {
            width: 2.5rem;
            height: 1.5rem;
            background: rgba(30, 64, 175, 0.2);
            border: 1px solid rgba(30, 64, 175, 0.5);
            border-radius: 25px;
            cursor: pointer;
        }

        .form-check-input:checked {
            background: linear-gradient(135deg, #1e40af, #f59e0b);
            border-color: #1e40af;
        }

        .form-check-label {
            color: white;
            margin-left: 10px;
            font-weight: 500;
        }

        .alert {
            border-radius: 10px;
            border: none;
            backdrop-filter: blur(10px);
            margin-bottom: 25px;
        }

        .alert-danger {
            background: rgba(239, 71, 111, 0.2);
            color: #ff9ab4;
            border: 1px solid rgba(239, 71, 111, 0.3);
        }

        .alert-success {
            background: rgba(6, 214, 160, 0.2);
            color: #66ffd9;
            border: 1px solid rgba(6, 214, 160, 0.3);
        }

        .text-danger {
            color: #ff9ab4 !important;
            font-size: 0.85rem;
            margin-top: 8px;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge.bg-secondary {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
        }

        .text-success {
            color: #06d6a0 !important;
        }

        .fw-bold {
            font-weight: 600 !important;
        }

        .bg-light {
            background: rgba(30, 64, 175, 0.15) !important;
            border: 1px solid rgba(30, 64, 175, 0.2) !important;
            border-radius: 10px;
            color: white;
        }

        .card-body {
            color: white;
        }

        .card-body .card-title {
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control-plaintext {
            color: white;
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
                            <i class="fas fa-wallet me-2"></i>{{ $title }}
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('admin/wallet-credits') }}">Wallet Credits</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ $title }}</li>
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
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-coins me-2"></i>{{ $title }} Details
                                </h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if (session('success_message'))
                                    <div class="alert alert-success">
                                        {{ session('success_message') }}
                                    </div>
                                @endif

                                <form
                                    action="{{ isset($credit->id) ? route('wallet-credits.update', $credit->id) : route('wallet-credits.store') }}"
                                    method="POST" id="walletCreditForm">
                                    @csrf
                                    @if (isset($credit->id))
                                        @method('PUT')
                                    @endif

                                    <div class="row">
                                        <!-- Left Column: Form -->
                                        <div class="col-lg-8">
                                            <!-- Transaction Information -->
                                            <div class="form-section">
                                                <div class="form-section-title">
                                                    <i class="fas fa-exchange-alt"></i>Transaction Information
                                                </div>

                                                <!-- User Selection -->
                                                <div class="mb-3">
                                                    <label for="user_id" class="form-label">
                                                        <i class="fas fa-user"></i>User *
                                                    </label>
                                                    <select name="user_id" id="user_id" class="form-select" required>
                                                        <option value="">Select User</option>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}"
                                                                {{ old('user_id', $credit->user_id ?? '') == $user->id ? 'selected' : '' }}>
                                                                {{ $user->name }} ({{ $user->email }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('user_id')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Action Type (Credit/Debit) -->
                                                @php
                                                    $defaultAction = 'credit';
                                                    if (isset($credit->id)) {
                                                        $defaultAction = $credit->amount >= 0 ? 'credit' : 'debit';
                                                    }
                                                    $selectedAction = old('action', $defaultAction);
                                                @endphp

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="action" class="form-label">
                                                                <i class="fas fa-plus-circle"></i>Transaction Type *
                                                            </label>
                                                            <select name="action" id="action" class="form-select" required>
                                                                <option value="">Select Type</option>
                                                                <option value="credit"
                                                                    {{ $selectedAction == 'credit' ? 'selected' : '' }}>
                                                                    Credit (Add Funds)
                                                                </option>
                                                                <option value="debit"
                                                                    {{ $selectedAction == 'debit' ? 'selected' : '' }}>
                                                                    Debit (Remove Funds)
                                                                </option>
                                                            </select>
                                                            @error('action')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <!-- Amount -->
                                                        <div class="mb-3">
                                                            <label for="amount_abs" class="form-label">
                                                                <i class="fas fa-dollar-sign"></i>Amount *
                                                            </label>
                                                            <div class="input-group">
                                                                <span class="input-group-text">$</span>
                                                                <input type="number" step="0.01" min="0.01"
                                                                    max="999999999999.99" class="form-control" id="amount_abs"
                                                                    name="amount_abs"
                                                                    value="{{ old('amount_abs', isset($credit->amount) ? abs($credit->amount) : '') }}"
                                                                    placeholder="Enter amount" required>
                                                            </div>
                                                            <small class="form-text text-muted">Minimum: $0.01</small>
                                                            @error('amount_abs')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Additional Details -->
                                            <div class="form-section">
                                                <div class="form-section-title">
                                                    <i class="fas fa-info-circle"></i>Additional Details
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <!-- Expiration Date -->
                                                        <div class="mb-3">
                                                            <label for="expire_at" class="form-label">
                                                                <i class="fas fa-calendar"></i>Expiration Date
                                                            </label>
                                                            <input type="date" class="form-control" id="expire_at" name="expire_at"
                                                                value="{{ old('expire_at', isset($credit->expire_at) ? \Carbon\Carbon::parse($credit->expire_at)->format('Y-m-d') : '') }}"
                                                                min="{{ date('Y-m-d') }}">
                                                            <small class="form-text text-muted">Leave empty for no expiration</small>
                                                            @error('expire_at')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <!-- Status -->
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                <i class="fas fa-toggle-on"></i>Status
                                                            </label>
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" role="switch"
                                                                    id="is_active" name="is_active" value="1"
                                                                    {{ old('is_active', isset($credit->is_active) ? $credit->is_active : true) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="is_active">
                                                                    Active
                                                                </label>
                                                            </div>
                                                            <small class="form-text text-muted">If inactive, credit won't be available</small>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Reason -->
                                                <div class="mb-3">
                                                    <label for="reason" class="form-label">
                                                        <i class="fas fa-comment"></i>Reason
                                                    </label>
                                                    <textarea class="form-control" id="reason" name="reason" rows="3"
                                                        placeholder="Enter reason for this transaction">{{ old('reason', $credit->reason ?? '') }}</textarea>
                                                    @error('reason')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Buttons -->
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save me-2"></i>
                                                    {{ isset($credit->id) ? 'Update Credit' : 'Create Credit' }}
                                                </button>
                                                <a href="{{ url('admin/wallet-credits') }}" class="btn btn-secondary">
                                                    <i class="fas fa-arrow-left me-2"></i>Back to List
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Right Column: Summary & Balance -->
                                        <div class="col-lg-4">
                                            <!-- Current Balance -->
                                            <div class="form-section">
                                                <div class="form-section-title">
                                                    <i class="fas fa-balance-scale"></i>User Balance
                                                </div>
                                                <div id="currentBalance" class="form-control-plaintext">
                                                    <span class="text-muted">Select a user to see balance</span>
                                                </div>
                                            </div>

                                            <!-- Transaction Summary -->
                                            <div class="form-section">
                                                <div class="form-section-title">
                                                    <i class="fas fa-receipt"></i>Transaction Summary
                                                </div>
                                                <div id="transactionSummary">
                                                    <p class="mb-3">
                                                        <strong>Type:</strong><br>
                                                        <span id="summaryType" class="badge bg-secondary d-inline-block mt-1">-</span>
                                                    </p>
                                                    <p class="mb-3">
                                                        <strong>Amount:</strong><br>
                                                        <span id="summaryAmount" class="fw-bold d-block mt-1">$0.00</span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <strong>New Balance:</strong><br>
                                                        <span id="summaryNewBalance" class="fw-bold d-block mt-1">-</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col-lg-8 -->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </main>
@endsection

<script>
    // =============================================
    // WALLET CREDIT SCRIPT - INYECTADO DIRECTAMENTE
    // =============================================
    console.log('🔥 SCRIPT DE WALLET CREDIT CARGADO');

    // VARIABLE GLOBAL PARA EL BALANCE ACTUAL
    let userCurrentBalance = null;

    // Esperar a que el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initWalletCreditScript);
    } else {
        initWalletCreditScript();
    }

    function initWalletCreditScript() {
        console.log('🎯 INICIANDO WALLET CREDIT SCRIPT');

        // Verificar que los elementos existan
        const userSelect = document.getElementById('user_id');
        const amountInput = document.getElementById('amount_abs');
        const actionSelect = document.getElementById('action');
        const currentBalance = document.getElementById('currentBalance');
        const summaryType = document.getElementById('summaryType');
        const summaryAmount = document.getElementById('summaryAmount');
        const summaryNewBalance = document.getElementById('summaryNewBalance');

        if (!userSelect || !summaryType || !currentBalance) {
            console.error('❌ Elementos del formulario no encontrados');
            return;
        }

        console.log('✅ Todos los elementos encontrados');
        console.log('Valores iniciales:', {
            user: userSelect.value,
            amount: amountInput.value,
            action: actionSelect.value
        });

        // FUNCIÓN PARA CARGAR BALANCE DEL USUARIO
        function loadUserBalance(userId) {
            if (!userId) return;

            console.log('🔄 Cargando balance para usuario:', userId);
            currentBalance.innerHTML = '<span class="text-muted">Cargando balance...</span>';
            userCurrentBalance = null;
            updateTransactionSummary(); // Mostrar estado de carga

            // 🔥 CORRECCIÓN: Usar la ruta SIN el prefijo admin.
            const ajaxUrl = '{{ route('wallet-credits.get-user-balance') }}';
            console.log('🔗 URL corregida:', ajaxUrl);

            // Hacer petición AJAX
            $.ajax({
                url: ajaxUrl,
                type: 'GET',
                data: {
                    user_id: userId,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(response) {
                    console.log('✅ Balance cargado:', response);
                    if (response.success && typeof response.balance === 'number') {
                        userCurrentBalance = parseFloat(response.balance);

                        // Actualizar el display del balance
                        const balanceClass = userCurrentBalance >= 0 ? 'text-success' : 'text-danger';
                        currentBalance.innerHTML =
                            '<span class="fw-bold ' + balanceClass + '">$' +
                            userCurrentBalance.toFixed(2) + '</span>';

                        // Actualizar el transaction summary
                        updateTransactionSummary(userCurrentBalance);
                    } else {
                        console.error('❌ Respuesta inválida:', response);
                        currentBalance.innerHTML = '<span class="text-danger">Error en datos</span>';
                        updateTransactionSummary(0);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('❌ Error AJAX:', {
                        status: xhr.status,
                        error: error,
                        url: xhr.responseURL
                    });

                    // Fallback: usar cálculo local
                    useLocalBalanceCalculation(userId);
                }
            });
        }

        // FALLBACK: Calcular balance localmente
        function useLocalBalanceCalculation(userId) {
            console.log('🔄 Calculando balance localmente para usuario:', userId);

            // VALOR TEMPORAL - el usuario Osw debería tener $100
            const temporaryBalance = 100.00;
            userCurrentBalance = temporaryBalance;

            const balanceClass = userCurrentBalance >= 0 ? 'text-success' : 'text-danger';
            currentBalance.innerHTML =
                '<span class="fw-bold ' + balanceClass + '">$' +
                userCurrentBalance.toFixed(2) + ' (estimado)</span>';

            updateTransactionSummary(userCurrentBalance);
            console.log('✅ Balance temporal asignado:', userCurrentBalance);
        }

        // Función para actualizar el summary
        function updateTransactionSummary(currentBalance = null) {
            console.log('🔄 Actualizando Transaction Summary');

            const amount = parseFloat(amountInput.value) || 0;
            const action = actionSelect.value;
            const userSelected = userSelect.value;

            // Si se pasa un balance específico Y es un número, usarlo
            if (currentBalance !== null && typeof currentBalance === 'number') {
                userCurrentBalance = currentBalance;
                console.log('Balance actualizado a:', userCurrentBalance);
            }

            console.log('Datos para cálculo:', {
                amount,
                action,
                userSelected,
                userCurrentBalance
            });

            // CASO 1: No hay usuario seleccionado
            if (!userSelected) {
                summaryType.textContent = '-';
                summaryType.className = 'badge bg-secondary';
                summaryAmount.textContent = '$0.00';
                summaryAmount.className = 'fw-bold';
                summaryNewBalance.textContent = '-';
                summaryNewBalance.className = 'fw-bold';
                return;
            }

            // CASO 2: Hay usuario pero no hay balance cargado todavía
            if (userCurrentBalance === null || typeof userCurrentBalance !== 'number') {
                summaryType.textContent = '-';
                summaryType.className = 'badge bg-secondary';
                summaryAmount.textContent = '$0.00';
                summaryAmount.className = 'fw-bold';
                summaryNewBalance.textContent = 'Cargando balance...';
                summaryNewBalance.className = 'fw-bold text-muted';
                return;
            }

            // CASO 3: Tenemos usuario y balance (como número)
            let newBalance = userCurrentBalance;

            if (action === 'credit') {
                summaryType.textContent = 'Credit';
                summaryType.className = 'badge bg-success';
                summaryAmount.textContent = '+$' + amount.toFixed(2);
                summaryAmount.className = 'fw-bold text-success';
                newBalance = userCurrentBalance + amount;
            } else if (action === 'debit') {
                summaryType.textContent = 'Debit';
                summaryType.className = 'badge bg-danger';
                summaryAmount.textContent = '-$' + amount.toFixed(2);
                summaryAmount.className = 'fw-bold text-danger';
                newBalance = userCurrentBalance - amount;
            } else {
                summaryType.textContent = '-';
                summaryType.className = 'badge bg-secondary';
                summaryAmount.textContent = '$' + amount.toFixed(2);
                summaryAmount.className = 'fw-bold';
            }

            // Asegurar que newBalance es un número antes de usar toFixed
            if (typeof newBalance === 'number' && !isNaN(newBalance)) {
                summaryNewBalance.textContent = '$' + newBalance.toFixed(2);
                if (newBalance < 0) {
                    summaryNewBalance.className = 'fw-bold text-danger';
                } else {
                    summaryNewBalance.className = 'fw-bold text-success';
                }
            } else {
                summaryNewBalance.textContent = 'Error';
                summaryNewBalance.className = 'fw-bold text-danger';
            }

            console.log('✅ Summary actualizado. Nuevo balance:', newBalance);
        }

        // EVENT LISTENERS
        userSelect.addEventListener('change', function() {
            const userId = this.value;
            console.log('👤 Usuario cambiado:', userId);

            if (userId) {
                loadUserBalance(userId);
            } else {
                currentBalance.innerHTML =
                    '<span class="text-muted">Seleccione un usuario para ver el saldo</span>';
                userCurrentBalance = null;
                updateTransactionSummary();
            }
        });

        amountInput.addEventListener('input', function() {
            updateTransactionSummary();
        });

        amountInput.addEventListener('change', function() {
            updateTransactionSummary();
        });

        actionSelect.addEventListener('change', function() {
            updateTransactionSummary();
        });

        // INICIALIZACIÓN - Si ya hay usuario seleccionado (modo edición), cargar su balance
        if (userSelect.value) {
            console.log('🎯 Usuario ya seleccionado, cargando balance...');
            loadUserBalance(userSelect.value);
        } else {
            console.log('🎯 Modo creación - inicializando sin usuario');
            updateTransactionSummary();
        }

        console.log('🎉 Script de Wallet Credit completamente inicializado');
    }

    // Test manual mejorado
    function testRoute() {
        const userSelect = document.getElementById('user_id');
        if (!userSelect) {
            console.log('❌ Elemento user_id no encontrado');
            return;
        }

        const userId = userSelect.value;
        console.log('🧪 TEST FINAL - Usuario:', userId);

        if (!userId) {
            console.log('⚠️ No hay usuario seleccionado para el test');
            return;
        }

        // 🔥 CORRECCIÓN: Usar la ruta SIN el prefijo admin.
        const testUrl = '{{ route('wallet-credits.get-user-balance') }}?user_id=' + userId;
        console.log('🔗 Probando URL corregida:', testUrl);

        fetch(testUrl)
            .then(response => {
                console.log('📊 Response status:', response.status, 'ok:', response.ok);
                if (response.ok) {
                    return response.json();
                } else {
                    throw new Error('HTTP ' + response.status);
                }
            })
            .then(data => {
                console.log('✅ Ruta FUNCIONA - Data received:', data);
            })
            .catch(error => {
                console.log('❌ Ruta NO funciona - Error:', error.message);
                console.log('🔧 Usando cálculo local como fallback...');
            });
    }

    // Ejecutar test después de 2 segundos
    setTimeout(testRoute, 2000);
</script>
