<style>
    aside.app-sidebar {
        background-color: #15646f !important;
    }

    .app-sidebar .nav-link {
        color: #ffffff;
        transition: background-color 0.3s, color 0.3s;
    }

    .app-sidebar .nav-link:hover,
    .app-sidebar .nav-link:focus {
        color: #ffffff;
        background-color: rgba(255, 255, 255, 0.15);
    }

    .app-sidebar .nav-link.active {
        color: #ffffff;
        background-color: rgba(0, 0, 0, 0.2);
    }

    .sidebar-menu>.nav-item>.nav-link.active {
        border-left: 3px solid #ffffff;
    }

    .app-sidebar .nav-link .form-select {
        background-color: transparent;
        border-color: rgba(255, 255, 255, 0.2);
        color: #fff;
        font-size: 0.875rem;
        padding: 0.25rem 0.5rem;
        width: auto;
    }

    .app-sidebar .nav-link .form-select:focus {
        border-color: #ffffff;
        box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.4);
    }

    .nav-arrow {
        transition: transform 0.2s;
    }

    .nav-item.menu-open .nav-arrow {
        transform: rotate(90deg);
    }
</style>
<aside style="background-color: #0d6efd" class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ url('/') }}" class="brand-link text-decoration-none">
            <span class="brand-text fw-light text-white" style="font-family: 'Poppins', sans-serif;">
                {{ __('YOU LIKE SOLUTION') }}
            </span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                aria-label="Main navigation">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link @yield('dashboard')" role="menuitem"
                        @if (request()->is('/')) aria-current="page" @endif>
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>{{ __('Dashboard') }}</p>
                    </a>
                </li>
                <li class="nav-item @yield('product-open')">
                    <a href="#product-menu" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="@yield('product-expanded', 'false')" aria-controls="product-menu">
                        <i class="nav-icon bi bi-tag-fill"></i>
                        <p>
                            {{ __('Products') }}
                            <i class="nav-arrow bi bi-chevron-right float-end"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview collapse @yield('product-show')" id="product-menu"
                        style="margin-left: 20px;">
                        <li class="nav-item">
                            <a href="{{ url('/product') }}" class="nav-link @yield('products')" role="menuitem">
                                <i class="nav-icon bi bi-cart-fill"></i>
                                <p>{{ __('List_Products') }}</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Category -->
                <li class="nav-item @yield('category-open')">
                    <a href="#category-menu" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="@yield('category-expanded', 'false')" aria-controls="category-menu">
                        <i class="nav-icon bi bi-tag-fill"></i>
                        <p>
                            {{ __('Categories') }}
                            <i class="nav-arrow bi bi-chevron-right float-end"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview collapse @yield('category-show')" id="category-menu"
                        style="margin-left: 20px;">
                        <li class="nav-item">
                            <a href="{{ url('/category') }}" class="nav-link @yield('categories')" role="menuitem">
                                <i class="nav-icon bi bi-tag-fill"></i>
                                <p>{{ __('Categories') }}</p>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- purchases --}}
                <li class="nav-item @yield('purchases-open')">
                    <a href="#purchases-menu" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="@yield('purchases-expanded', 'false')" aria-controls="purchases-menu">
                        <i class="nav-icon bi bi-tag-fill"></i>
                        <p>
                            {{ __('Purchases') }}
                            <i class="nav-arrow bi bi-chevron-right float-end"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview collapse @yield('purchases-show')" id="purchases-menu"
                        style="margin-left: 20px;">
                        <li class="nav-item">
                            <a href="{{ url('/purchases') }}" class="nav-link @yield('purchases')" role="menuitem">
                                <i class="nav-icon bi bi-tag-fill"></i>
                                <p>{{ __('Purchases') }}</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- Sales -->
                <li class="nav-item @yield('sales-open')">
                    <a href="#sales-menu" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="@yield('sales-expanded', 'false')" aria-controls="sales-menu">
                        <i class="nav-icon bi bi-cash-stack"></i>
                        <p>
                            {{ __('Sales') }}
                            <i class="nav-arrow bi bi-chevron-right float-end"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview collapse @yield('sales-show')" id="sales-menu" style="margin-left: 20px;">
                        <li class="nav-item">
                            <a href="{{ url('/sales') }}" class="nav-link @yield('sales')" role="menuitem">
                                <i class="nav-icon bi bi-cash-stack"></i>
                                <p>{{ __('Sales') }}</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- Settings -->
                <li class="nav-item @yield('unit-open')">
                    <a href="#unit-menu" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="@yield('unit-expanded', 'false')" aria-controls="unit-menu">
                        <i class="nav-icon bi bi-gear-fill"></i>
                        <p>
                            {{ __('Settings') }}
                            <i class="nav-arrow bi bi-chevron-right float-end"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview collapse @yield('unit-show')" id="unit-menu" style="margin-left: 20px;">
                        <li class="nav-item">
                            <a href="{{ url('/unit') }}" class="nav-link @yield('unit')" role="menuitem">
                                <i class="nav-icon bi bi-rulers"></i>
                                <p>{{ __('Unit') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/supplier') }}" class="nav-link @yield('Suppliers')" role="menuitem">
                                <i class="nav-icon bi bi-truck"></i>
                                <p>{{ __('Supplier') }}</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- People -->
                <li class="nav-item @yield('customer-open')">
                    <a href="#customer-menu" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="@yield('customer-expanded', 'false')" aria-controls="customer-menu">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>{{ __('People') }}</p>
                        <i class="nav-arrow bi bi-chevron-right float-end"></i>
                    </a>
                    <ul class="nav nav-treeview collapse @yield('customer-show')" id="customer-menu"
                        style="margin-left: 20px;">
                        <li class="nav-item">
                            <a href="{{ url('/customer') }}" class="nav-link @yield('customers')" role="menuitem">
                                <i class="nav-icon bi bi-people-fill"></i>
                                <p>{{ __('Customer') }}</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview collapse @yield('user-show')" id="user-menu"
                        style="margin-left: 20px;">
                        <li class="nav-item">
                            <a href="{{ url('/users') }}" class="nav-link @yield('users')" role="menuitem">
                                <i class="nav-icon bi bi-people-fill"></i>
                                <p>{{ __('User') }}</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Reports Section -->
                <li class="nav-item @yield('reports-open')">
                    <a href="#reports-menu" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="@yield('reports-expanded', 'false')" aria-controls="reports-menu">
                        <i class="nav-icon bi bi-graph-up"></i>
                        <p>
                            {{ __('Reports') }}
                            <i class="nav-arrow bi bi-chevron-right float-end"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview collapse @yield('reports-show')" id="reports-menu"
                        style="margin-left: 20px;">
                        <li class="nav-item">
                            <a href="{{ route('reports.index') }}"
                                class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-file-earmark-text"></i>
                                <p>របាយការណ៍</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reports.days') }}"
                                class="nav-link {{ request()->routeIs('reports.days') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-file-earmark-text"></i>
                                <p>លក់ប្រចាំថ្ងៃ</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reports.purchase') }}"
                                class="nav-link {{ request()->routeIs('reports.purchase') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-file-earmark-text"></i>
                                <p>ការទិញចូល</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reports.stockin_stockout') }}"
                                class="nav-link {{ request()->routeIs('reports.stockin_stockout') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-file-earmark-text"></i>
                                <p>{{ __('stockin_stockout') }}</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
