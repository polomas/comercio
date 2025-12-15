@extends('admin.layout.layout')

@section('content')
    <style>
        :root{
            --primary: #0b5ed7;
            --accent: #ffc107;
            --muted: #94a3b8;
            --glass: rgba(255,255,255,0.04);
            --glass-border: rgba(255,255,255,0.06);
            --radius: 12px;
        }

        .app-content-header{background: linear-gradient(135deg,var(--primary), #1e3a8a);color:#fff;padding:18px;border-radius:var(--radius);box-shadow:0 8px 30px rgba(2,6,23,0.45);}
        .app-content-header h3{margin:0;font-weight:700}

        .card{background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border-radius:12px;border:1px solid rgba(255,255,255,0.04);box-shadow:0 8px 30px rgba(2,6,23,0.3)}
        .card-body{padding:22px;color:#fff}

        label{color:var(--muted);font-weight:600}
        .form-text{color:rgba(255,255,255,0.6)}

        .form-control, .form-select{background:var(--glass) !important;border:1px solid var(--glass-border) !important;color:#fff !important;border-radius:10px;padding:10px}

        /* Force native selects to use dark background and white text */
        select.form-control, select.form-select {
            background: var(--glass) !important;
            border: 1px solid var(--glass-border) !important;
            color: #fff !important;
            border-radius: 10px;
            padding: 10px;
            -webkit-appearance: none;
            appearance: none;
        }

        select.form-control option, select.form-select option {
            background: #0b1220 !important;
            color: #fff !important;
        }

        /* Select2 containers */
        .select2-container .select2-selection--multiple,
        .select2-container .select2-selection--single,
        .select2-container--default .select2-selection--single {
            background: var(--glass) !important;
            border: 1px solid var(--glass-border) !important;
            color: #fff !important;
            border-radius: 8px;
        }

        .select2-container--default .select2-results__option[aria-selected=true],
        .select2-container--default .select2-results__option--highlighted {
            background: rgba(11,78,215,0.95) !important;
            color: #fff !important;
        }

        /* Tom-Select / TomSelect (ts) controls */
        .ts-control, .tom-select, .ts-control input {
            background: var(--glass) !important;
            color: #fff !important;
            border: 1px solid var(--glass-border) !important;
            border-radius: 8px !important;
        }

        .ts-dropdown [data-selectable].option { background:#0b1220 !important; color:#fff !important }
        .ts-dropdown [data-selectable].option.selected { background:#0b5ed7 !important; color:#fff !important }
        .form-control::placeholder{color:rgba(255,255,255,0.45) !important}
        .form-control:focus, .form-select:focus{box-shadow:0 8px 24px rgba(11,78,215,0.12);border-color:var(--primary) !important}

        /* Buttons */
        .btn-primary{background:linear-gradient(135deg,var(--primary),var(--accent));border:none;border-radius:10px;padding:10px 14px;font-weight:700}
        .btn-primary:hover{transform:translateY(-2px)}

        /* Select2 / Tom-Select readability */
        .select2-container .select2-selection--multiple{background:var(--glass);border:1px solid var(--glass-border);color:#fff}
        .select2-container--default .select2-results__option[aria-selected=true]{background:rgba(11,78,215,0.9);color:#fff}

        .ts-dropdown [data-selectable].option.active, .ts-dropdown [data-selectable].option:hover, .ts-dropdown [data-selectable].option:focus{background-color: #0b5ed7;color:#fff}
        .ts-dropdown [data-selectable].option.selected{background-color:#0a58ca;color:#fff}

        /* Multi-select helper buttons */
        .select-all, .deselect-all{border-radius:8px}

        /* Small adjustments for badges/errors */
        .text-danger{color:#ff6b6b}
        small.text-danger{font-weight:600}

        /* Responsive tweaks */
        @media (max-width:768px){ .card-body{padding:14px} }
    </style>

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">{{ $title }}</h3>
                    </div>
                    <div class="col-md-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('coupons.index') }}">Coupons</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <div class="card mb-4">
                    <div class="card-body">
                        @if (Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ Session::get('success_message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form
                            action="{{ isset($coupon->id) ? route('coupons.update', $coupon->id) : route('coupons.store') }}"
                            method="POST">
                            @csrf
                            @if (isset($coupon->id))
                                @method('PUT')
                            @endif

                            {{-- Coupon option & code --}}
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Coupon Option</label><br>
                                        <div class="form-check form-check-inline">
                                            <input id="couponOptionAutomatic" class="form-check-input" type="radio"
                                                name="coupon_option" value="Automatic"
                                                {{ old('coupon_option', $coupon->coupon_option ?? 'Automatic') === 'Automatic' ? 'checked' : '' }}>
                                            <label for="couponOptionAutomatic" class="form-check-label">Automatic</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input id="couponOptionManual" class="form-check-input" type="radio"
                                                name="coupon_option" value="Manual"
                                                {{ old('coupon_option', $coupon->coupon_option ?? 'Manual') === 'Manual' ? 'checked' : '' }}>
                                            <label for="couponOptionManual" class="form-check-label">Manual</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" id="couponCodeWrapper">
                                    <div class="form-group">
                                        <label for="coupon_code">Coupon Code</label>
                                        <div class="input-group">
                                            <input type="text" name="coupon_code" id="coupon_code" class="form-control"
                                                placeholder="Coupon Code"
                                                value="{{ old('coupon_code', $coupon->coupon_code ?? '') }}">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-outline-secondary" id="regenCoupon"
                                                    title="Regenerate">
                                                    <i class="fas fa-sync-alt"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Automatic will generate a code — you may
                                            customize it here</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Coupon type, amount type --}}
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Coupon Check</label><br>
                                        <div class="form-check form-check-inline">
                                            <input id="couponTypeMultiple" class="form-check-input" type="radio"
                                                name="coupon_type" value="Multiple"
                                                {{ old('coupon_type', $coupon->coupon_type ?? 'Multiple') === 'Multiple' ? 'checked' : '' }}>
                                            <label for="couponTypeMultiple" class="form-check-label">Multiple Times</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input id="couponTypeSingle" class="form-check-input" type="radio"
                                                name="coupon_type" value="Single"
                                                {{ old('coupon_type', $coupon->coupon_type ?? 'Single') === 'Single' ? 'checked' : '' }}>
                                            <label for="couponTypeSingle" class="form-check-label">Single Times</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Amount Type</label><br>
                                        <div class="form-check form-check-inline">
                                            <input id="amountTypePercent" class="form-check-input" type="radio"
                                                name="amount_type" value="percentage"
                                                {{ old('amount_type', $coupon->amount_type ?? 'percentage') === 'percentage' ? 'checked' : '' }}>
                                            <label for="amountTypePercent" class="form-check-label">Percentage (%)</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input id="amountTypeFixed" class="form-check-input" type="radio"
                                                name="amount_type" value="fixed"
                                                {{ old('amount_type', $coupon->amount_type ?? 'fixed') === 'fixed' ? 'checked' : '' }}>
                                            <label for="amountTypeFixed" class="form-check-label">Fixed ($)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Amount, min/ max qty & expiry --}}
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="amount">Amount</label>
                                        <input type="number" step="0.01" name="amount" id="amount"
                                            class="form-control" min="0" required
                                            value="{{ old('amount', $coupon->amount ?? '') }}">
                                        @error('amount')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="min_qty">Min Quantity</label>
                                        <select name="min_qty" id="min_qty" class="form-control">
                                            <option value="">Select Min Qty</option>
                                            @for ($i = 1; $i <= 10; $i++)
                                                <option value="{{ $i }}"
                                                    {{ old('min_qty', $coupon->min_qty ?? '') == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="max_qty">Max Quantity</label>
                                        <select name="max_qty" id="max_qty" class="form-control">
                                            <option value="">Select Max Qty</option>
                                            @for ($i = 1; $i <= 10; $i++)
                                                <option value="{{ $i }}"
                                                    {{ old('max_qty', $coupon->max_qty ?? '') == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                            @for ($i = 150; $i <= 1000; $i += 50)
                                                <option value="{{ $i }}"
                                                    {{ old('max_qty', $coupon->max_qty ?? '') == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="expiry_date">Expiry Date</label>
                                        <input type="date" name="expiry_date" id="expiry_date" class="form-control"
                                            value="{{ old('expiry_date', isset($coupon->expiry_date) ? \Carbon\Carbon::parse($coupon->expiry_date)->format('Y-m-d') : '') }}"
                                            min="{{ date('Y-m-d') }}" required>
                                        @error('expiry_date')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Price range --}}
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="min_cart_value">Min Price Range</label>
                                        <input type="number" step="0.01" name="min_cart_value" id="min_cart_value"
                                            class="form-control" min="0"
                                            value="{{ old('min_cart_value', $coupon->min_cart_value ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="max_cart_value">Max Price Range</label>
                                        <input type="number" step="0.01" name="max_cart_value" id="max_cart_value"
                                            class="form-control" min="0"
                                            value="{{ old('max_cart_value', $coupon->max_cart_value ?? '') }}">
                                    </div>
                                </div>
                            </div>
                            <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">

                            <style>
                                /* Estilo al pasar el cursor o al navegar con el teclado */
                                .ts-dropdown [data-selectable].option.active,
                                .ts-dropdown [data-selectable].option:hover,
                                .ts-dropdown [data-selectable].option:focus {
                                    background-color: #007bff;
                                    /* Color de fondo azul */
                                    color: #fff;
                                    /* Color del texto blanco */
                                }

                                /* Estilo para las opciones seleccionadas */
                                .ts-dropdown [data-selectable].option.selected {
                                    background-color: #0056b3;
                                    /* Un azul más oscuro */
                                    color: #fff;
                                }
                            </style>
                            {{-- Selected Categories & Brands w/ Select All / Deselect All --}}
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="categoriesSelect">Categories</label>
                                        <select name="categories[]" id="categoriesSelect" class="form-control select2"
                                            multiple style="color:#000" data-actions-box="true"
                                            data-placeholder="Select categories" data-allow-clear="true">
                                            @foreach ($categories as $category)
                                                <option value="{{ $category['id'] }}"
                                                    @if (in_array($category['id'], $selCats)) selected @endif>
                                                    {{ $category['category_name'] ?? ($category['name'] ?? '') }}
                                                </option>
                                                @foreach ($category['subcategories'] ?? [] as $subcategory)
                                                    <option value="{{ $subcategory['id'] }}"
                                                        @if (in_array($subcategory['id'], $selCats)) selected @endif>
                                                        &nbsp;&nbsp;--&nbsp;{{ $subcategory['category_name'] ?? ($subcategory['name'] ?? '') }}
                                                    </option>
                                                    @foreach ($subcategory['subcategories'] ?? [] as $subsubcategory)
                                                        <option value="{{ $subsubcategory['id'] }}"
                                                            @if (in_array($subsubcategory['id'], $selCats)) selected @endif>
                                                            &nbsp;&nbsp;--&nbsp;{{ $subsubcategory['category_name'] ?? ($subsubcategory['name'] ?? '') }}
                                                        </option>
                                                    @endforeach
                                                @endforeach
                                            @endforeach
                                        </select>
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-sm btn-success select-all"
                                                data-target="#categoriesSelect">Select All</button>
                                            <button type="button" class="btn btn-sm btn-danger deselect-all"
                                                data-target="#categoriesSelect">Deselect All</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="brandsSelect">Brands</label>
                                        <select name="brands[]" id="brandsSelect" class="form-control select2" multiple
                                            data-placeholder="Select brands" data-allow-clear="true">
                                            @foreach ($brands as $id => $name)
                                                <option value="{{ $id }}"
                                                    {{ in_array($id, old('brands', $selBrands ?? [])) ? 'selected' : '' }}>
                                                    {{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-sm btn-success select-all"
                                                data-target="#brandsSelect">Select All</button>
                                            <button type="button" class="btn btn-sm btn-danger deselect-all"
                                                data-target="#brandsSelect">Deselect All</button>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            {{-- Users multi-select (optional) --}}
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Users</label>
                                        <select name="users[]" id="usersSelect" class="form-control select2-tags"
                                            multiple>
                                            @foreach ($users as $user)
                                                {{-- Corregido: $usere -> $users --}}
                                                <option value="{{ $user['email'] }}"
                                                    @if (in_array($user['email'], $selUsers)) selected @endif>{{ $user['email'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-sm btn-success select-all"
                                                data-target="#usersSelect">Select All</button>
                                            <button type="button" class="btn btn-sm btn-danger deselect-all"
                                                data-target="#usersSelect">Deselect All</button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
                            {{-- visibility checkbox  --}}
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="form-group d-flex align-items-center">
                                        <input type="checkbox" name="visible" id="visible" value="1"
                                            {{ old('visible', $coupon->visible ?? 0) == 1 ? 'checked' : '' }}
                                            class="form-check-input">
                                        <label for="visible" class="mb-0">&nbsp;Visible in Cart</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-sm btn-primary"> {{-- Corregido: type="submit" y class="btn-primary" --}}
                                    {{ isset($coupon->id) ? 'Update Coupon' : 'Add Coupon' }}
                                </button>
                                <a href="{{ route('coupons.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </main>
@endsection
