<!-- Ejemplo con SimpleBar -->
<link rel="stylesheet" href="https://unpkg.com/simplebar@latest/dist/simplebar.css" />
<script src="https://unpkg.com/simplebar@latest/dist/simplebar.min.js"></script>

<script src="https://unpkg.com/@phosphor-icons/web"></script>
<style>
    .sidebar {
        max-height: 80vh;
        overflow-y: auto;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        transition: background 0.3s ease, color 0.3s ease;
        color: #E8D5B7;
        border: 1px solid transparent;
    }

    .nav-link:hover {
        background: linear-gradient(135deg, #8B7355, #A0916B);
        color: #FFFFFF;
        border-color: #CD853F;
        box-shadow: 0 2px 8px rgba(205, 133, 63, 0.3);
    }

    .nav-link.active {
        background: linear-gradient(135deg, #A0522D, #CD853F);
        color: #FFFFFF;
        border-color: #8B4513;
        box-shadow: 0 4px 12px rgba(139, 69, 19, 0.4);
    }

    /* Íconos Phosphor */
    .nav-icon {
        flex-shrink: 0;
        width: 24px;
        height: 24px;
        font-size: 1.4rem;
        color: #DAA520;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* Texto del sidebar */
    .nav-link p {
        margin: 0;
        flex-grow: 1;
        font-size: 15px;
        color: inherit;
    }

    .app-sidebar {
        background: linear-gradient(180deg, #2F1B14 0%, #5D4E37 50%, #8B7355 100%);
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        color: #E8D5B7;
        border-right: 2px solid #A0522D;
        box-shadow: inset -5px 0 15px rgba(0, 0, 0, 0.3);
    }

    /* Íconos Phosphor */
    .nav-icon {
        font-size: 1.4rem;
        /* Más grandes y visuales */
        color: #DAA520;
        /* Color dorado cuero */
        width: 28px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    /* Hover y active */
    .nav-link:hover .nav-icon,
    .nav-link.active .nav-icon {
        color: #FFD700;
        transform: scale(1.1);
        /* Efecto visual sutil */
    }

    /* Flechas de navegación */
    .nav-arrow {
        font-size: 1rem;
        color: #DAA520;
        margin-left: auto;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .nav-link:hover .nav-arrow,
    .nav-link.active .nav-arrow {
        color: #FFD700;
        transform: translateX(4px);
    }

    /* Submenús */
    .nav-treeview .nav-link {
        padding-left: 2rem;
        font-size: 14px;
        color: #C4A484;
    }

    .nav-treeview .nav-link.active {
        background: linear-gradient(135deg, #8B4513, #A0522D);
        color: #FFFFFF;
    }

    /* Separación visual entre secciones */
    .nav-item.menu-open>.nav-link {
        font-weight: 500;
        color: #ffffff;
        padding-top: 0.75rem;
        padding-bottom: 0.5rem;
    }

    /* Estilos para la sección del usuario */
    .user-panel {
        display: flex;
        align-items: center;
        padding: 1.5rem 1rem 1rem;
        border-bottom: 2px solid #8B4513;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #3B2F2F, #5C4B3B);
    }

    .user-image {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #DAA520;
        margin-right: 12px;
        box-shadow: 0 2px 8px rgba(218, 165, 32, 0.3);
    }

    .user-info {
        flex: 1;
    }

    .user-name {
        color: #FFFFFF;
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 4px;
    }

    .user-role {
        color: #FFD700;
        font-size: 13px;
        font-weight: 500;
    }

    .user-status {
        display: flex;
        align-items: center;
        font-size: 12px;
        color: #90EE90;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        background-color: #90EE90;
        border-radius: 50%;
        margin-right: 6px;
    }

    /* Brand section */
    .sidebar-brand {
        background: linear-gradient(135deg, #1C1C1C, #2F1B14);
        border-bottom: 2px solid #8B4513;
        padding: 1rem;
    }

    .brand-link {
        color: #E8D5B7 !important;
        text-decoration: none;
    }

    .brand-link:hover {
        color: #FFD700 !important;
    }

    .brand-text {
        color: #DAA520 !important;
        font-weight: bold;
    }
</style>

<aside class="app-sidebar sidebar bg-body-secondary shadow" data-simplebar data-bs-theme="dark" id="validator">

    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <a href="./index.html" class="brand-link">
            <img src="{{ asset('admin/images/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">Admin Panel</span>
        </a>
    </div>

    <!-- Sección del Usuario -->
    <div class="user-panel">
        @php
            $admin = Auth::guard('admin')->user();
            $profileImage = $admin->image
                ? asset('admin/images/photos/' . $admin->image)
                : asset('admin/images/default-user.png');
        @endphp

        <img src="{{ $profileImage }}" alt="User Image" class="user-image">
        <div class="user-info">
            <div class="user-name">{{ $admin->name ?? 'Admin User' }}</div>
            <div class="user-role">{{ ucfirst($admin->type ?? 'Administrator') }}</div>
            <div class="user-status">
                <span class="status-dot"></span>
                Online
            </div>
        </div>
    </div>

    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item menu-open">
                    <a href="#" class="nav-link active">
                        <i class="ph ph-planet nav-icon"></i>
                        <p>
                            Admin Management
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/dashboard') }}"
                                class="nav-link {{ Session::get('page') == 'dashboard' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/update-password') }}"
                                class="nav-link {{ Session::get('page') == 'update-password' ? 'active' : '' }}">
                                <i class="ph ph-key nav-icon"></i>
                                <p>Update Password</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/update-details') }}"
                                class="nav-link {{ Session::get('page') == 'update-details' ? 'active' : '' }}">
                                <i class="ph ph-user-gear nav-icon"></i>
                                <p>Update Details</p>
                            </a>
                        </li>
                        @if (Auth::guard('admin')->user()->role == 'admin')
                            <li class="nav-item">
                                <a href="{{ url('admin/subadmins') }}"
                                    class="nav-link {{ Session::get('page') == 'subadmins' ? 'active' : '' }}">
                                    <i class="ph ph-users-three nav-icon"></i>
                                    <p>Subadmins</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>

                <li
                    class="nav-item {{ in_array(Session::get('page'), ['categories', 'brands', 'products', 'filters']) ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ in_array(Session::get('page'), ['categories', 'brands', 'products', 'filters']) ? 'active' : '' }}">
                        <i class="ph ph-stack nav-icon"></i>
                        <p>
                            Catalogue
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/categories') }}"
                                class="nav-link {{ Session::get('page') == 'categories' ? 'active' : '' }}">
                                <i class="ph ph-stack nav-icon"></i>
                                <p>categories</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/brands') }}"
                                class="nav-link {{ Session::get('page') == 'brands' ? 'active' : '' }}">
                                <i class="ph ph-trademark nav-icon"></i>
                                <p>Brands</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/products') }}"
                                class="nav-link {{ Session::get('page') == 'products' ? 'active' : '' }}">
                                <i class="ph ph-package nav-icon"></i>
                                <p>Products</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/filters') }}"
                                class="nav-link {{ Session::get('page') == 'filters' ? 'active' : '' }}">
                                <i class="ph ph-funnel nav-icon"></i>
                                <p>Filters</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Banners --}}
                <li
                    class="nav-item {{ Session::get('page') == 'banners' || Session::get('page') == 'coupons' ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ Session::get('page') == 'banners' || Session::get('page') == 'coupons' ? 'active' : '' }}">
                        <i class="ph ph-image-square nav-icon"></i>
                        <p>
                            Banners Manage
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/banners') }}"
                                class="nav-link {{ Session::get('page') == 'banners' ? 'active' : '' }}">
                                <i class="ph ph-image nav-icon"></i>
                                <p>banners</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/coupons') }}"
                                class="nav-link {{ Session::get('page') == 'coupons' ? 'active' : '' }}">
                                <i class="ph ph-ticket nav-icon"></i>
                                <p>coupons</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Content / CMS --}}
                <li class="nav-item {{ Session::get('page') == 'pages' ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Session::get('page') == 'pages' ? 'active' : '' }}">
                        <i class="ph ph-file-text nav-icon"></i>
                        <p>
                            Content
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/pages') }}" class="nav-link {{ Session::get('page') == 'pages' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Pages</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/subscribers') }}" class="nav-link {{ Session::get('page') == 'subscribers' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Subscribers</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Users --}}
                <li class="nav-item {{ Session::get('page') == 'users' ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Session::get('page') == 'users' ? 'active' : '' }}">
                        <i class="ph ph-users nav-icon"></i>
                        <p>
                            Users Management
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/users') }}"
                                class="nav-link {{ Session::get('page') == 'users' ? 'active' : '' }}">
                                <i class="ph ph-user nav-icon"></i>
                                <p>users</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Currencies --}}
                <li class="nav-item {{ Session::get('page') == 'currencies' ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Session::get('page') == 'currencies' ? 'active' : '' }}">
                        <i class="ph ph-chart-line-up nav-icon"></i>
                        <p>
                            Currencies Manage
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/currencies') }}"
                                class="nav-link {{ Session::get('page') == 'currencies' ? 'active' : '' }}">
                                <i class="ph ph-currency-circle-dollar nav-icon"></i>
                                <p>currencies</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Reviews --}}
                <li class="nav-item {{ Session::get('page') == 'reviews' ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Session::get('page') == 'reviews' ? 'active' : '' }}">
                        <i class="ph ph-star nav-icon"></i>
                        <p>
                            Reviews Manage
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/reviews') }}"
                                class="nav-link {{ Session::get('page') == 'reviews' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>reviews</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item {{ Session::get('page') == 'wallet_credits' ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ Session::get('page') == 'wallet_credits' ? 'active' : '' }}">
                        <i class="ph ph-wallet nav-icon"></i>
                        <p>
                            Wallet Manage
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/wallet-credits') }}"
                                class="nav-link {{ Session::get('page') == 'wallet_credits' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Wallet Credits</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item {{ Session::get('page') == 'orders' ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Session::get('page') == 'orders' ? 'active' : '' }}">
                        <i class="ph ph-shopping-cart nav-icon"></i>
                        <p>
                            Orders Manage
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('orders.index') }}"
                                class="nav-link {{ Session::get('page') == 'orders' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>All Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('orders.index') }}?status=pending"
                                class="nav-link {{ Session::get('page') == 'orders' && request('status') == 'pending' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Pending Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('orders.index') }}?status=processing"
                                class="nav-link {{ Session::get('page') == 'orders' && request('status') == 'processing' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Processing</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('orders.index') }}?status=shipped"
                                class="nav-link {{ Session::get('page') == 'orders' && request('status') == 'shipped' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Shipped</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('orders.index') }}?status=delivered"
                                class="nav-link {{ Session::get('page') == 'orders' && request('status') == 'delivered' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Delivered</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('orders.statistics') }}"
                                class="nav-link {{ Session::get('page') == 'orders_statistics' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Statistics</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Inventory Management --}}
                <li class="nav-item {{ Session::get('page') == 'inventory' ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Session::get('page') == 'inventory' ? 'active' : '' }}">
                        <i class="ph ph-package nav-icon"></i>
                        <p>
                            Inventory Manage
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.inventory.index') }}"
                                class="nav-link {{ Session::get('page') == 'inventory' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Inventory</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Stripe Payment --}}
                <li class="nav-item {{ Session::get('page') == 'stripe' ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Session::get('page') == 'stripe' ? 'active' : '' }}">
                        <i class="ph ph-credit-card nav-icon"></i>
                        <p>
                            Stripe Payment
                            <i class="ph ph-caret-right nav-arrow"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/stripe-settings') }}"
                                class="nav-link {{ Session::get('page') == 'stripe' ? 'active' : '' }}">
                                <i class="ph ph-circle nav-icon"></i>
                                <p>Settings</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<!-- tu contenido -->
