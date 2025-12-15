<?php
use App\Models\Category;
$categories = Category::getCategories('Front');
$totalCartItems = totalCartItems();
?>
<style>
    .nav-item .dropdown-menu {
        right: 0;
        left: auto;
        min-width: 220px;
        z-index: 99999 !important;
        /* Aumentado significativamente */
    }

    /* FIX CRÍTICO PARA DROPDOWNS TAPADOS */
    .navbar-nav .dropdown-menu {
        z-index: 99999 !important;
        position: absolute !important;
    }

    .navbar {
        position: relative;
        z-index: 1000;
    }

    .navbar-collapse {
        overflow: visible !important;
    }

    /* Remover cualquier overflow que pueda estar cortando */
    .container-fluid,
    .container,
    .row {
        overflow: visible !important;
    }

    .badge {
        display: inline-block;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        line-height: 20px;
        text-align: center;
        border-radius: 10px;
        color: #444;
        font-size: 12px;
        font-weight: bold;
        position: absolute;
        top: -8px;
        right: -8px;
    }

    .currency-option {
        transition: all 0.2s ease-in-out;
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        cursor: pointer;
    }

    .currency-option:hover {
        background-color: #eef2f7;
        color: #1a1a1a;
    }

    .currency-option.active {
        background-color: #3f6ed3;
        color: #fff;
        font-weight: 300;
        box-shadow: 0 0 0 2px rgba(63, 110, 211, 0.2);
    }

    .flag-placeholder {
        border: 1px solid #dee2e6;
        border-radius: 2px;
        background: #f8f9fa;
    }

    /* Efectos hover mejorados */
    .dropdown-item:hover {
        background: rgba(99, 102, 241, 0.1) !important;
        transform: translateX(5px);
        border-radius: 8px;
        margin: 0 8px;
        width: calc(100% - 16px);
    }

    .nav-link.dropdown-toggle:hover {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
    }

    /* Efecto glass en el nav principal */
    .navbar {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.8) !important;
    }
</style>

<!-- Topbar Start -->
<div class="container-fluid">
    <div class="row bg-secondary py-2 px-xl-5">
        <div class="col-lg-6 d-none d-lg-block">
            <div class="d-inline-flex align-items-center">
                <a class="text-dark" href="#">FAQs</a>
                <span class="text-muted px-2">|</span>
                <a class="text-dark" href="#">Help</a>
                <span class="text-muted px-2">|</span>
                <a class="text-dark" href="#">Support</a>
                <span class="text-muted px-2">|</span>

                {{-- Currency Switcher Dropdown --}}
                <div class="dropdown">
                    <button class="btn btn-link text-dark text-decoration-none dropdown-toggle p-0" type="button"
                        id="currencyDropdown" data-toggle="dropdown" aria-expanded="false">
                        @php
                            $currentCurrency =
                                \App\Models\Currency::where('code', session('currency_code', 'USD'))->first() ?:
                                \App\Models\Currency::where('is_base', true)->first();
                        @endphp
                        @if ($currentCurrency && $currentCurrency->flag)
                            <img src="{{ asset('front/images/flags/' . $currentCurrency->flag) }}"
                                alt="{{ $currentCurrency->code }}" style="height: 16px; width: 24px;" class="mr-1">
                        @endif
                        <span class="current-currency-symbol">{{ $currentCurrency->symbol ?? '$' }}</span>
                        <span class="current-currency-code">{{ $currentCurrency->code ?? 'USD' }}</span>
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="currencyDropdown">
                        @php
                            $currencies = \App\Models\Currency::where('status', 1)
                                ->orderBy('is_base', 'desc')
                                ->orderBy('name')
                                ->get();
                        @endphp

                        @foreach ($currencies as $currency)
                            <li>
                                <a class="dropdown-item currency-option {{ session('currency_code', 'USD') == $currency->code ? 'active' : '' }}"
                                    href="#" data-currency="{{ $currency->code }}"
                                    data-symbol="{{ $currency->symbol }}">
                                    @if ($currency->flag)
                                        <img src="{{ asset('front/images/flags/' . $currency->flag) }}"
                                            alt="{{ $currency->code }}" style="height: 16px; width: 24px;"
                                            class="mr-2">
                                    @else
                                        <span class="flag-placeholder mr-2"
                                            style="width: 24px; display: inline-block;"></span>
                                    @endif
                                    <strong>{{ $currency->symbol }} {{ $currency->code }}</strong> -
                                    {{ $currency->name }}
                                    @if ($currency->is_base)
                                        <small class="text-muted ml-1">(Base)</small>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6 text-center text-lg-right">
            <div class="d-inline-flex align-items-center">
                <a class="text-dark px-2" href="">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a class="text-dark px-2" href="">
                    <i class="fab fa-twitter"></i>
                </a>
                <a class="text-dark px-2" href="">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a class="text-dark px-2" href="">
                    <i class="fab fa-instagram"></i>
                </a>
                <a class="text-dark pl-2" href="">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="row align-items-center py-3 px-xl-5">
        <div class="col-lg-3 d-none d-lg-block">
            <a href="" class="text-decoration-none">
                <h1 class="m-0 display-5 font-weight-semi-bold"><span
                        class="text-primary font-weight-bold border px-1 mr-0">O</span>swaldo&nbsp;<span
                        class="text-primary font-weight-bold border px-1 mr-0">M</span>akers</h1>
            </a>
        </div>
        <div class="col-lg-6 col-6 text-left">
            <div class="search-wrapper" style="position: relative; width: 100%;">
                <form action="javaScript:void(0);" style="margin-right: 2rem;">
                    <div class="input-group">
                        <input type="text" class="form-control" id="search_input" placeholder="Search for products."
                            name="q">
                        <div class="input-group-append">
                            <span class="input-group-text bg-transparent text-primary">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                    </div>
                </form>
                <div id="search_results"
                    style="position: absolute; top: 100%; left: 0; right: 0; background: #fff; width: 100%; z-index: 9999; border-top: none;">
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6 text-right">
            <a href="" class="btn border position-relative">
                <i class="fas fa-heart text-primary"></i>
                <span class="badge">0</span>
            </a>
            <a href="{{ route('cart.index') }}" class="btn border position-relative">
                <i class="fas fa-shopping-cart text-primary"></i>
                <span class="badge totalCartItems">{{ $totalCartItems ?? 0 }}</span>
            </a>
        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar Start -->
<div class="container-fluid mb-2">
    <div class="row border-top px-xl-5">
        <!-- Left: Categories -->
        <div class="col-lg-3 d-none d-lg-block">
            <a class="btn shadow-none d-flex align-items-center justify-content-between bg-primary text-white w-100"
                data-toggle="collapse" href="#navbar-vertical" style="height: 65px; margin-top: -1px; padding: 0 30px;">
                <h6 class="m-0">Categories</h6>
                <i class="fa fa-angle-down text-dark"></i>
            </a>
            <nav class="collapse position-absolute navbar navbar-vertical navbar-light align-items-start p-0 border border-top-0 border-bottom-0 bg-light"
                id="navbar-vertical" style="width: calc(100% - 30px); z-index: 9999;">
                <div class="navbar-nav w-100">
                    @foreach ($categories as $category)
                        @if ($category['menu_status'] == 1)
                            @if (count($category['subcategories']) > 0)
                                <div class="nav-item dropdown">
                                    <a href="{{ url($category['url']) }}" class="nav-link dropdown-toggle"
                                        data-toggle="dropdown">
                                        {{ $category['name'] }}
                                    </a>
                                    <div
                                        class="dropdown-menu position-absolute bg-secondary border-0 rounded-0 w-100 m-0">
                                        @foreach ($category['subcategories'] as $subcategory)
                                            @if ($subcategory['menu_status'] == 1)
                                                <a href="{{ url($subcategory['url']) }}"
                                                    class="dropdown-item">{{ $subcategory['name'] }}</a>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <a href="{{ url($category['url']) }}"
                                    class="nav-item nav-link">{{ $category['name'] }}</a>
                            @endif
                        @endif
                    @endforeach
                </div>
            </nav>
        </div>

        <!-- Right: Main Navbar -->
        <div class="col-lg-9">
            <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0"
                style="position: relative; z-index: 1000;">
                <a href="" class="text-decoration-none d-block d-lg-none">
                    <h1 class="m-0 display-5 font-weight-semi-bold">
                        <span class="text-primary font-weight-bold border px-1 mr-1">O</span>swaldo&nbsp;
                        <span class="text-primary font-weight-bold border px-1 mr-1">M</span>akers
                    </h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse"
                    style="position: relative; z-index: 1001;">
                    <div class="navbar-nav mr-auto py-0">
                        <a href="{{ url('/') }}" class="nav-item nav-link">Home</a>
                        @foreach ($categories as $category)
                            @if ($category['menu_status'] == 1)
                                @if (count($category['subcategories']) > 0)
                                    <div class="nav-item dropdown">
                                        <a href="{{ url($category['url']) }}" class="nav-link dropdown-toggle"
                                            data-toggle="dropdown">
                                            {{ $category['name'] }}
                                        </a>
                                        <div class="dropdown-menu rounded-0 m-0">
                                            @foreach ($category['subcategories'] as $subcategory)
                                                @if ($subcategory['menu_status'] == 1)
                                                    @if (count($subcategory['subcategories']) > 0)
                                                        <div class="dropdown-submenu">
                                                            <a href="{{ url($subcategory['url']) }}"
                                                                class="dropdown-item dropdown-toggle">
                                                                {{ $subcategory['name'] }}
                                                                <i class="fas fa-angle-right ml-2"></i>
                                                            </a>
                                                            <div class="dropdown-menu">
                                                                @foreach ($subcategory['subcategories'] as $subSubcategory)
                                                                    @if ($subSubcategory['menu_status'] == 1)
                                                                        <a href="{{ url($subSubcategory['url']) }}"
                                                                            class="dropdown-item">
                                                                            {{ $subSubcategory['name'] }}
                                                                        </a>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @else
                                                        <a href="{{ url($subcategory['url']) }}"
                                                            class="dropdown-item">
                                                            {{ $subcategory['name'] }}
                                                        </a>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ url($category['url']) }}" class="nav-item nav-link">
                                        {{ $category['name'] }}
                                    </a>
                                @endif
                            @endif
                        @endforeach
                        <a href="contact.html" class="nav-item nav-link">Contact</a>
                    </div>

                    <div class="navbar-nav ml-auto py-0" style="position: relative;">
                        @auth
                            <!-- Usuario logueado - DROPDOWN CORREGIDO -->
                            <div class="nav-item dropdown" style="position: static;">
                                <a href="{{ route('user.account') }}"
                                    class="nav-link dropdown-toggle d-flex align-items-center" data-toggle="dropdown"
                                    style="position: relative;">
                                    <i data-ph-icon="user" class="mr-2" style="font-size: 1.2rem;"></i>
                                    {{ auth()->user()->name }}
                                    <i data-ph-icon="caret-down" class="ml-1" style="font-size: 0.9rem;"></i>
                                </a>
                                <div class="dropdown-menu rounded-lg m-0 border-0 shadow-lg"
                                    style="
                                        backdrop-filter: blur(20px);
                                        background: rgba(255, 255, 255, 0.95);
                                        border: 1px solid rgba(255, 255, 255, 0.2);
                                        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
                                        min-width: 240px;
                                        z-index: 99999 !important;
                                        position: absolute !important;
                                        right: 0 !important;
                                        left: auto !important;
                                        top: 100% !important;
                                    ">
                                    <a href="{{ route('user.account') }}"
                                        class="dropdown-item d-flex align-items-center py-3 px-4"
                                        style="border-bottom: 1px solid rgba(0, 0, 0, 0.05);">
                                        <i data-ph-icon="user-circle" class="mr-3"
                                            style="font-size: 1.1rem; color: #4f46e5;"></i>
                                        <span style="font-weight: 500;">My Account</span>
                                    </a>

                                    <a href="{{ route('user.user.change.password') }}"
                                        class="dropdown-item d-flex align-items-center py-3 px-4"
                                        style="border-bottom: 1px solid rgba(0, 0, 0, 0.05);">
                                        <i data-ph-icon="key" class="mr-3"
                                            style="font-size: 1.1rem; color: #10b981;"></i>
                                        <span style="font-weight: 500;">Change Password</span>
                                    </a>

                                    <a href="{{ route('user.orders.index') }}"
                                        class="dropdown-item d-flex align-items-center py-3 px-4"
                                        style="border-bottom: 1px solid rgba(0, 0, 0, 0.05);">
                                        <i data-ph-icon="shopping-bag" class="mr-3"
                                            style="font-size: 1.1rem; color: #f59e0b;"></i>
                                        <span style="font-weight: 500;">My Orders</span>
                                    </a>

                                    @if (auth()->user()->isVendor())
                                        <a href="#" class="dropdown-item d-flex align-items-center py-3 px-4"
                                            style="border-bottom: 1px solid rgba(0, 0, 0, 0.05);">
                                            <i data-ph-icon="storefront" class="mr-3"
                                                style="font-size: 1.1rem; color: #8b5cf6;"></i>
                                            <span style="font-weight: 500;">Vendor Dashboard</span>
                                        </a>
                                    @endif

                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ url('admin/dashboard') }}"
                                            class="dropdown-item d-flex align-items-center py-3 px-4"
                                            style="border-bottom: 1px solid rgba(0, 0, 0, 0.05);">
                                            <i data-ph-icon="gear" class="mr-3"
                                                style="font-size: 1.1rem; color: #6b7280;"></i>
                                            <span style="font-weight: 500;">Admin Panel</span>
                                        </a>
                                    @endif

                                    <div class="dropdown-divider my-2" style="border-color: rgba(0, 0, 0, 0.1);"></div>

                                    <form action="{{ route('user.logout') }}" method="POST" class="d-inline w-100">
                                        @csrf
                                        <button type="submit"
                                            class="dropdown-item d-flex align-items-center py-3 px-4 w-100 border-0 bg-transparent">
                                            <i data-ph-icon="sign-out" class="mr-3"
                                                style="font-size: 1.1rem; color: #ef4444;"></i>
                                            <span style="font-weight: 500;">Logout</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- Usuario no logueado -->
                            <a href="{{ route('user.login') }}" class="nav-item nav-link"
                                style="font-weight: 500;">Login</a>
                            <a href="{{ route('user.register') }}" class="nav-item nav-link"
                                style="font-weight: 500;">Register</a>
                        @endauth
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- Navbar End -->

<!-- Phosphor Icons -->
<script src="https://unpkg.com/@phosphor-icons/web"></script>
