<header class="main-nav">
    <nav style="min-height: -webkit-fill-available;">
        <div class="main-navbar">
            <div id="mainnav">
                <ul class="nav-menu custom-scrollbar">
                    <li class="back-btn">
                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
                    </li>

                    {{-- Dashboard --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ routeActive('dashboard') }}" href="{{ route('dashboard') }}">
                            <i data-feather="home"></i><span>Dashboard</span>
                        </a>
                    </li>

                    {{-- Categories --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array(Route::currentRouteName(), ['categories.index','categories.create','categories.edit']) ? 'active' : '' }}"
                           href="{{ route('categories.index') }}">
                            <i data-feather="tag"></i><span>Categories</span>
                        </a>
                    </li>

                    {{-- Products --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array(Route::currentRouteName(), ['products.index','products.create','products.edit']) ? 'active' : '' }}"
                           href="{{ route('products.index') }}">
                            <i data-feather="box"></i><span>Products</span>
                        </a>
                    </li>

                    {{-- Stock Management --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array(Route::currentRouteName(), ['stock.in','stock.out','stock.history']) ? 'active' : '' }}"
                           href="javascript:void(0)">
                            <i data-feather="package"></i><span>Stock Management</span>
                        </a>
                        <ul class="nav-submenu menu-content" style="display: {{ in_array(Route::currentRouteName(), ['stock.in','stock.out','stock.history']) ? 'block' : 'none' }};">
                            <li>
                                <a href="{{ route('stock.in') }}"
                                   class="{{ Route::currentRouteName() == 'stock.in' ? 'active' : '' }}">
                                    <i data-feather="arrow-down-circle"></i> Stock In
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('stock.out') }}"
                                   class="{{ Route::currentRouteName() == 'stock.out' ? 'active' : '' }}">
                                    <i data-feather="arrow-up-circle"></i> Stock Out
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('stock.history') }}"
                                   class="{{ Route::currentRouteName() == 'stock.history' ? 'active' : '' }}">
                                    <i data-feather="clock"></i> History
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Administration --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array(Route::currentRouteName(), ['users.index','users.create','users.edit']) ? 'active' : '' }}"
                           href="javascript:void(0)">
                            <i data-feather="settings"></i><span>Administration</span>
                        </a>
                        <ul class="nav-submenu menu-content" style="display: {{ in_array(Route::currentRouteName(), ['users.index','users.create','users.edit']) ? 'block' : 'none' }};">
                            <li>
                                <a href="{{ route('users.index') }}"
                                   class="{{ in_array(Route::currentRouteName(), ['users.index','users.create','users.edit']) ? 'active' : '' }}">
                                    <i data-feather="users"></i> Users
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>