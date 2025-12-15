@extends('admin.layout.layout')
@section('content')
    <main class="app-main">
        <style>
            .action-buttons a {
                text-decoration: none; // 🔥 Elimina subrayado heredado
                background: none !important
            }

            .action-buttons i {
                font-size: 18px;
                color: #4169e1;
                text-decoration: none;
                border: none;
                background: transparent;
                background: none;
                vertical-align: middle;
                line-height: 1;
            }

            .btn-custom {
                background-color: transparent !important;
                border: none !important;
                box-shadow: none !important;
            }
        </style>
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3>Settings</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Currencies</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content" id="validator">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4" id="validator">
                            <div class="card-header" id="validator">
                                <h3 class="card-title mb-0">Currencies</h3>
                                @if ($currenciesModule && ($currenciesModule['edit_access'] == 1 || $currenciesModule['full_access'] == 1))
                                    <a style="float:right; display-inile-block" href="{{ url('admin/currencies/create') }}"
                                        class="btn btn-primary ms-auto">
                                        <i class="fas fa-plus me-2"></i>Add Currency
                                    </a>
                                @endif
                            </div>

                            <div class="card-body">
                                @if (Session::has('success_message'))
                                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                        <strong>Success!</strong> {{ Session::get('success_message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover" id="currencies">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Flag</th>
                                                <th>Name</th>
                                                <th>Code</th>
                                                <th>Symbol</th>
                                                <th>Rate</th>
                                                <th>Base</th>
                                                <th>Created On</th>
                                                @if (isset($currenciesModule) && ($currenciesModule['edit_access'] == 1 || $currenciesModule['full_access'] == 1))
                                                    <th style="width: 150px;">Actions</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($currencies as $currency)
                                                <tr id="currency-row-{{ $currency->id }}">
                                                    <td>{{ $currency->id }}</td>
                                                    <td>
                                                        @if ($currency->flag)
                                                            <img src="{{ asset('front/images/flags/' . $currency->flag) }}"
                                                                alt="{{ $currency->code }}" style="height: 16px;">
                                                        @else
                                                            <span class="text-muted">--</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $currency->name }}</td> {{-- ❌ CORREGIDO: $currencies->name → $currency->name --}}
                                                    <td>{{ $currency->code }}</td> {{-- ❌ CORREGIDO: $currencies->code → $currency->code --}}
                                                    <td>{{ $currency->symbol }}</td> {{-- ❌ CORREGIDO: $currencies->symbol → $currency->symbol --}}
                                                    <td>{{ number_format($currency->rate, 8) }}</td>
                                                    <td>
                                                        @if ($currency->is_base)
                                                            <span class="badge bg-success text-white">Base</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ optional($currency->created_at)->format('F j, Y, g:i a') }}</td>
                                                    {{-- ❌ CORREGIDO: $user->created_at → $currency->created_at --}}

                                                    @if (isset($currenciesModule) && ($currenciesModule['edit_access'] == 1 || $currenciesModule['full_access'] == 1))
                                                        <td>
                                                            <div class="action-buttons">
                                                                {{-- Status Toggle --}}
                                                                @if ($currency->status == 1)
                                                                    <a href="javascript:void(0)"
                                                                        class="updateCurrencyStatus"
                                                                        data-currency-id="{{ $currency->id }}"
                                                                        style="color: #3f6ed3">
                                                                        <i class="fas fa-toggle-on text-success"
                                                                            data-status="Active"></i>&nbsp;&nbsp;
                                                                    </a>
                                                                @else
                                                                    <a href="javascript:void(0)"
                                                                        class="updateCurrencyStatus" {{-- ❌ CORREGIDO: UpdateCurrencyStatus → updateCurrencyStatus --}}
                                                                        data-currency-id="{{ $currency->id }}"
                                                                        style="color: grey">
                                                                        <i class="fas fa-toggle-off"
                                                                            data-status="Inactive"></i></a>
                                                                @endif

                                                                {{-- Edit --}}
                                                                @if ($currenciesModule['edit_access'] == 1 || $currenciesModule['full_access'] == 1)
                                                                    <a href="{{ url('admin/currencies/' . $currency->id . '/edit') }}"
                                                                        class="btn-action btn-edit" title="Edit">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                @endif

                                                                {{-- Delete --}}
                                                                @if ($currenciesModule['full_access'] == 1)
                                                                    <form
                                                                        action="{{ route('admin.currencies.destroy', $currency->id) }}"
                                                                        method="POST" style="display: inline;">
                                                                        @csrf
                                                                        @method('DELETE')&nbsp;
                                                                        <button type="submit"
                                                                            class="btn-action btn-delete btn-custom bastaDelete"
                                                                            data-module="currency"
                                                                            data-id="{{ $currency->id }}"
                                                                            title="Delete Currency">
                                                                            <i class="fas fa-trash" style="color: #9b111e"></i>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
