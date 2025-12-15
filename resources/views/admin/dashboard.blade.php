@extends('admin.layout.layout')

@section('styles')
    <style>
        /* 1. Fondo (Sin cambios) */
        body {
            background-color: #000000 !important;
        }

        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
        }

        /* Contenido transparente (Sin cambios) */
        .app-main,
        .app-content-header,
        .app-content {
            background-color: transparent !important;
            z-index: 2;
        }

        .app-content-header h3,
        .breadcrumb-item a,
        .breadcrumb-item.active {
            color: #ffffff !important;
        }

        /* 2. Estilo Ultra-Oscuro y Rectangular (Ajustes CLAVE) */

        .small-box.glass-box {
            /* Propiedades Glassmorphism */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 18px !important;

            /* CLAVE: Borde exterior uniforme y sutil (Gris muy oscuro) */
            border: 1px solid rgba(100, 100, 100, 0.4) !important;

            /* Sombra más sutil */
            box-shadow: 0 5px 20px 0 rgba(0, 0, 0, 0.8) !important;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            overflow: hidden;
            color: white !important;

            /* CLAVE: Control de Altura REDUCIDA (Ajuste #1) */
            min-height: 140px !important;
            /* REDUCIDO de 180px a 140px */
            height: 100% !important;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .small-box.glass-box:hover {
            transform: translateY(-5px);
            /* Sombra más neutra */
            box-shadow: 0 15px 40px 0 rgba(0, 0, 0, 0.5) !important;
        }

        .small-box .inner {
            padding: 20px 20px !important;
            flex-grow: 1 !important;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            position: relative;
            z-index: 3;
        }

        /* Ocultar el número (o hacerlo muy pequeño) y hacer el texto blanco */
        .small-box h3 {
            font-weight: 800 !important;
            font-size: 0.9rem !important;
            /* Hacemos el número muy pequeño */
            color: rgba(255, 255, 255, 0.4) !important;
            /* Texto muy tenue */
            margin-bottom: 2px;
            order: 1;
        }

        .small-box p {
            font-size: 1.2rem !important;
            font-weight: 600;
            opacity: 1;
            margin-bottom: 0px;
            color: #ffffff;
            /* Texto principal blanco */
            order: 2;
        }

        /* Texto adicional como "Out: 0" */
        .small-box p small {
            display: none !important;
        }


        /* CLAVE: Icono Grande, Semi-Transparente y Centrado */
        .small-box .icon {
            opacity: 0.03 !important;
            /* Reducido aún más la opacidad */
            font-size: 80px !important;
            /* REDUCIDO de 100px a 80px (Ajuste #2) */

            /* PROPIEDADES PARA CENTRADO ABSOLUTO */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            right: auto;
            bottom: auto;
            color: #ffffff !important;
            z-index: 2;
        }

        /* Ajustar el pie de página */
        .small-box-footer {
            /* CLAVE: Ocultar el footer para el estilo ultra-limpio */
            display: none !important;
        }

        /* 3. Paleta de Colores SUTILES (Ultra-Transparentes) (Ajuste #3) */
        /* Fondos base específicos por color de Bootstrap */

        /* Azul/Primary (e.g., Categorías, CMS Pages) */
        .small-box.text-bg-primary {
            /* Estilo cuero marrón oscuro */
            background: linear-gradient(135deg, #654321, #8B4513, #A0522D) !important;
            border-left: 3px solid rgba(139, 69, 19, 0.8) !important;
            /* Borde sutil a la izquierda */
        }

        /* Verde/Success (e.g., Products) */
        .small-box.text-bg-success {
            /* Estilo cuero marrón con toques verdes */
            background: linear-gradient(135deg, #5D4E37, #8B7355, #A0916B) !important;
            border-left: 3px solid rgba(139, 115, 85, 0.8) !important;
        }

        /* Gris/Secondary (e.g., Brands, Enquiries) */
        .small-box.text-bg-secondary {
            /* Estilo cuero grisáceo */
            background: linear-gradient(135deg, #4B4B4B, #696969, #8B8B8B) !important;
            border-left: 3px solid rgba(105, 105, 105, 0.8) !important;
        }

        /* Cyan/Info (e.g., Users, Low Stock, Orders) */
        .small-box.text-bg-info {
            /* Estilo cuero con tonos azules */
            background: linear-gradient(135deg, #3B2F2F, #5C4B3B, #7D5A4A) !important;
            border-left: 3px solid rgba(125, 90, 74, 0.8) !important;
        }

        /* Amarillo/Warning (e.g., Coupons, Currencies) */
        .small-box.text-bg-warning {
            /* Estilo cuero con tonos amarillos */
            background: linear-gradient(135deg, #8B7355, #A0916B, #B8A085) !important;
            border-left: 3px solid rgba(184, 160, 133, 0.8) !important;
        }

        /* Rojo/Danger (e.g., Stripe Inactive) */
        .small-box.text-bg-danger {
            /* Estilo cuero rojizo */
            background: linear-gradient(135deg, #8B4513, #A0522D, #CD853F) !important;
            border-left: 3px solid rgba(205, 133, 63, 0.8) !important;
        }

        /* Negro/Dark (e.g., Wallet Credit) */
        .small-box.text-bg-dark {
            /* Estilo cuero negro */
            background: linear-gradient(135deg, #2F2F2F, #4B4B4B, #696969) !important;
            border-left: 3px solid rgba(75, 75, 75, 0.8) !important;
        }
    </style>
@endsection

@section('content')
    <div id="particles-js"></div>
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Dashboard</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#" class="text-white">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">
                                Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        {{-- Alerts --}}
        @if (Session::has('success_message'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                <strong>Success</strong>{{ Session::get('success_message') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (Session::has('error_message'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                <strong>Error</strong>{{ Session::get('error_message') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="app-content">
            <div class="container-fluid">
                <div class="row g-4 align-items-stretch">

                    {{-- 1. CATEGORIAS (text-bg-primary) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/categories') }}" class="text-decoration-none">
                            <div class="small-box text-bg-primary glass-box">
                                <div class="inner">
                                    <h3>{{ \App\Models\Category::count() }}</h3>
                                    <p>Categorías</p>
                                </div>
                                {{-- ICONO DE CARRITO DE COMPRAS (Shopping Cart) --}}
                                <div class="icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <div class="small-box-footer link-light">
                                    Más info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 2. PRODUCTS (text-bg-success) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/products') }}" class="text-decoration-none">
                            <div class="small-box text-bg-success glass-box">
                                <div class="inner">
                                    <h3>{{ \App\Models\Product::count() }}</h3>
                                    <p>Products</p>
                                </div>
                                {{-- ICONO DE CÓDIGO DE BARRAS (Barcode) --}}
                                <div class="icon">
                                    <i class="fas fa-barcode"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 3. BRANDS (text-bg-secondary) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/brands') }}" class="text-decoration-none">
                            <div class="small-box text-bg-secondary glass-box">
                                <div class="inner">
                                    <h3>{{ \App\Models\Brand::count() }}</h3>
                                    <p>Brands</p>
                                </div>
                                {{-- ICONO DE ETIQUETA/MARCA (Tag) --}}
                                <div class="icon">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 4. USERS (SUBADMINS) (text-bg-info) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/subadmins') }}" class="text-decoration-none">
                            <div class="small-box text-bg-info glass-box">
                                <div class="inner">
                                    <h3>{{ \App\Models\User::count() }}</h3>
                                    <p>Users</p>
                                </div>
                                {{-- ICONO DE GRUPO DE USUARIOS (Users) --}}
                                <div class="icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 5. LOW STOCK (INVENTORY) (text-bg-info) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ route('admin.inventory.index') }}" class="text-decoration-none">
                            <div class="small-box text-bg-info glass-box">
                                <div class="inner">
                                    <h3>{{ $counts['inventory']['total'] ?? 0 }}</h3>
                                    <p>Low Stock</p>
                                </div>
                                {{-- ICONO DE ALMACÉN/CAJA (Warehouse/Box) --}}
                                <div class="icon">
                                    <i class="fas fa-warehouse"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    Inventory <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 6. ORDERS (text-bg-info) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/orders') }}" class="text-decoration-none">
                            <div class="small-box text-bg-info glass-box">
                                <div class="inner">
                                    <h3>{{ \App\Models\Order::count() }}</h3>
                                    <p>Orders</p>
                                </div>
                                {{-- ICONO DE PORTAPAPELES/LISTA (Clipboard/List) --}}
                                <div class="icon">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 7. COUPONS (text-bg-warning) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/coupons') }}" class="text-decoration-none h">
                            <div class="small-box text-bg-warning glass-box">
                                <div class="inner">
                                    <h3>{{ \App\Models\Coupon::count() }}</h3>
                                    <p>Coupons</p>
                                </div>
                                {{-- ICONO DE CUPÓN (Tag/Coupon) --}}
                                <div class="icon">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 8. WALLET CREDIT (text-bg-dark) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/wallet-credits') }}" class="text-decoration-none">
                            <div class="small-box text-bg-dark glass-box">
                                <div class="inner">
                                    <h3>
                                        ${{ number_format(\App\Models\WalletCredit::valid()->sum('amount'), 2) }}</h3>
                                    <p>Wallet Credit</p>
                                </div>
                                {{-- ICONO DE BILLETERA (Wallet) --}}
                                <div class="icon">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 9. CMS PAGES (text-bg-primary) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/pages') }}" class="text-decoration-none">
                            <div class="small-box text-bg-primary glass-box">
                                <div class="inner">
                                    <h3>{{ \App\Models\Page::count() }}</h3>
                                    <p>CMS Pages</p>
                                </div>
                                {{-- ICONO DE PÁGINA/DOCUMENTO (File/Page) --}}
                                <div class="icon">
                                    <i class="far fa-file-alt"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 10. STRIPE PAYMENT (text-bg-success o text-bg-danger) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/stripe-settings') }}" class="text-decoration-none">
                            <div
                                class="small-box {{ \App\Models\StripeSetting::where('status', true)->exists() ? 'text-bg-success' : 'text-bg-danger' }} glass-box">
                                <div class="inner">
                                    <h3 style="font-size: 1.5rem;">

                                        {{ \App\Models\StripeSetting::where('status', true)->exists() ? '✓ Active' : '✗ Inactive' }}
                                    </h3>
                                    <p>Stripe Payment</p>
                                </div>
                                {{-- ICONO DE AJUSTES (Cog/Settings) --}}
                                <div class="icon">
                                    <i class="fas fa-cog"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    Settings <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 11. CURRENCIES (text-bg-warning) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/currencies') }}" class="text-decoration-none">
                            <div class="small-box text-bg-warning glass-box">
                                <div class="inner">
                                    <h3>{{ \App\Models\Currency::count() }}</h3>
                                    <p>Currencies</p>
                                </div>
                                {{-- ICONO DE MONEDAS (Money/Currencies) --}}
                                <div class="icon">
                                    <i class="fas fa-coins"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 12. PAGES (text-bg-primary) --}}
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('admin/pages') }}" class="text-decoration-none">
                            <div class="small-box text-bg-primary glass-box">
                                <div class="inner">
                                    <h3>{{ \App\Models\Page::count() }}</h3>
                                    <p>Pages</p>
                                </div>
                                {{-- ICONO DE PÁGINA (Book Open) --}}
                                <div class="icon">
                                    <i class="fas fa-book-open"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- 13. ENQUIRIES (text-bg-secondary) --}}
                    <div class="col-lg-3 col-6">
                        <a href="#" class="text-decoration-none">
                            <div class="small-box text-bg-secondary glass-box">
                                <div class="inner">
                                    <h3>0</h3>
                                    <p>Enquiries</p>
                                </div>
                                {{-- ICONO DE BURBUJA DE CHAT/MENSAJE (Comment) --}}
                                <div class="icon">
                                    <i class="far fa-comment"></i>
                                </div>
                                <div
                                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('scripts')
    {{-- Scripts de particles.js (Sin cambios) --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            /* Configuración básica de particles.js */
            particlesJS('particles-js', {
                "particles": {
                    "number": {
                        "value": 80,
                        "density": {
                            "enable": true,
                            "value_area": 800
                        }
                    },
                    "color": {
                        "value": "#9d4bff"
                    },
                    "shape": {
                        "type": "circle",
                    },
                    "opacity": {
                        "value": 0.5,
                        "random": false,
                    },
                    "size": {
                        "value": 3,
                        "random": true,
                    },
                    "line_linked": {
                        "enable": true,
                        "distance": 150,
                        "color": "#00ffff",
                        "opacity": 0.4,
                        "width": 1
                    },
                    "move": {
                        "enable": true,
                        "speed": 6,
                        "direction": "none",
                        "random": false,
                        "straight": false,
                        "out_mode": "out",
                        "bounce": false,
                    }
                },
                "interactivity": {
                    "detect_on": "canvas",
                    "events": {
                        "onhover": {
                            "enable": true,
                            "mode": "grab"
                        },
                        "onclick": {
                            "enable": true,
                            "mode": "push"
                        },
                        "resize": true
                    }
                },
                "retina_detect": true
            });
        });
    </script>
@endsection
