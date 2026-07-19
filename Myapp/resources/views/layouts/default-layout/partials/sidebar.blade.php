@php
    $currentRoute = Route::currentRouteName();

    $catalogRoutes = [
        'products.index', 'products.create', 'products.edit', 'products.show',
        'categories.index', 'categories.create', 'categories.edit',
        'textures.index', 'textures.create', 'textures.edit',
    ];

    $stockRoutes = [
        'stock.in', 'stock.out', 'stock.history', 'stock.edit', 'debts.index',
    ];

    $adminRoutes = [
        'users.index', 'users.create', 'users.edit',
    ];
@endphp

<header class="main-nav">
    <nav style="min-height: -webkit-fill-available;">
        <div class="main-navbar">
            <div id="mainnav">
                <ul class="nav-menu custom-scrollbar">
                    <li class="back-btn">
                        <div class="mobile-back text-end">
                            <span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i>
                        </div>
                    </li>

                    <li class="sidebar-main-title">
                        <div>
                            <h6>{{ __('app.section_main') }}</h6>
                            <p>{{ __('app.section_main_hint') }}</p>
                        </div>
                    </li>

                    <li class="dropdown">
                        <a class="nav-link menu-title {{ routeActive('dashboard') }}" href="{{ route('dashboard') }}">
                            <i data-feather="home"></i><span>{{ __('app.dashboard') }}</span>
                        </a>
                    </li>

                    <li class="dropdown">
                        <a class="nav-link menu-title {{ routeActive('calendar.index') }}" href="{{ route('calendar.index') }}">
                            <i data-feather="calendar"></i><span>{{ __('app.calendar') }}</span>
                        </a>
                    </li>

                    <li class="sidebar-main-title">
                        <div>
                            <h6>{{ __('app.section_catalog') }}</h6>
                            <p>{{ __('app.section_catalog_hint') }}</p>
                        </div>
                    </li>

                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array($currentRoute, $catalogRoutes) ? 'active' : '' }}"
                           href="javascript:void(0)">
                            <i data-feather="archive"></i><span>{{ __('app.catalog') }}</span>
                        </a>
                        <ul class="nav-submenu menu-content" style="display: {{ in_array($currentRoute, $catalogRoutes) ? 'block' : 'none' }};">
                            <li>
                                <a href="{{ route('products.index') }}"
                                   class="{{ in_array($currentRoute, ['products.index', 'products.create', 'products.edit', 'products.show']) ? 'active' : '' }}">
                                    <i data-feather="box"></i> {{ __('app.products') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('categories.index') }}"
                                   class="{{ in_array($currentRoute, ['categories.index', 'categories.create', 'categories.edit']) ? 'active' : '' }}">
                                    <i data-feather="tag"></i> {{ __('app.categories') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('textures.index') }}"
                                   class="{{ in_array($currentRoute, ['textures.index', 'textures.create', 'textures.edit']) ? 'active' : '' }}">
                                    <i data-feather="grid"></i> {{ __('app.textures') }}
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidebar-main-title">
                        <div>
                            <h6>{{ __('app.section_operations') }}</h6>
                            <p>{{ __('app.section_operations_hint') }}</p>
                        </div>
                    </li>

                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array($currentRoute, $stockRoutes) ? 'active' : '' }}"
                           href="javascript:void(0)">
                            <i data-feather="package"></i><span>{{ __('app.stock_management') }}</span>
                        </a>
                        <ul class="nav-submenu menu-content" style="display: {{ in_array($currentRoute, $stockRoutes) ? 'block' : 'none' }};">
                            <li>
                                <a href="{{ route('stock.in') }}"
                                   class="{{ $currentRoute == 'stock.in' ? 'active' : '' }}">
                                    <i data-feather="arrow-down-circle"></i> {{ __('app.stock_in') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('stock.out') }}"
                                   class="{{ $currentRoute == 'stock.out' ? 'active' : '' }}">
                                    <i data-feather="arrow-up-circle"></i> {{ __('app.stock_out') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('stock.history') }}"
                                   class="{{ $currentRoute == 'stock.history' ? 'active' : '' }}">
                                    <i data-feather="clock"></i> {{ __('app.history') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('debts.index') }}"
                                   class="{{ $currentRoute == 'debts.index' ? 'active' : '' }}">
                                    <i data-feather="credit-card"></i> {{ __('app.debts') }}
                                </a>
                            </li>
                        </ul>
                    </li>

                    @role('Admin')
                    <li class="sidebar-main-title">
                        <div>
                            <h6>{{ __('app.administration') }}</h6>
                            <p>{{ __('app.section_admin_hint') }}</p>
                        </div>
                    </li>

                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array($currentRoute, $adminRoutes) ? 'active' : '' }}"
                           href="javascript:void(0)">
                            <i data-feather="settings"></i><span>{{ __('app.administration') }}</span>
                        </a>
                        <ul class="nav-submenu menu-content" style="display: {{ in_array($currentRoute, $adminRoutes) ? 'block' : 'none' }};">
                            <li>
                                <a href="{{ route('users.index') }}"
                                   class="{{ in_array($currentRoute, $adminRoutes) ? 'active' : '' }}">
                                    <i data-feather="users"></i> {{ __('app.users') }}
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endrole
                </ul>
            </div>
        </div>
    </nav>
</header>
