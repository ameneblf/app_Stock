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
                            <i data-feather="home"></i><span>{{ __('app.dashboard') }}</span>
                        </a>
                    </li>
                    {{-- Calendar --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ routeActive('calendar.index') }}"
                        href="{{ route('calendar.index') }}">
                            <i data-feather="calendar"></i><span>{{ __('app.calendar') }}</span>
                        </a>
                    </li>

                    {{-- Categories --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array(Route::currentRouteName(), ['categories.index','categories.create','categories.edit']) ? 'active' : '' }}"
                           href="{{ route('categories.index') }}">
                            <i data-feather="tag"></i><span>{{ __('app.categories') }}</span>
                        </a>
                    </li>

                    {{-- Textures --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array(Route::currentRouteName(), ['textures.index','textures.create','textures.edit']) ? 'active' : '' }}"
                           href="{{ route('textures.index') }}">
                            <i data-feather="grid"></i><span>{{ __('app.textures') }}</span>
                        </a>
                    </li>

                    {{-- Products --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array(Route::currentRouteName(), ['products.index','products.create','products.edit']) ? 'active' : '' }}"
                           href="{{ route('products.index') }}">
                            <i data-feather="box"></i><span>{{ __('app.products') }}</span>
                        </a>
                    </li>

                    {{-- Stock Management --}}
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array(Route::currentRouteName(), ['stock.in','stock.out','stock.history','debts.index']) ? 'active' : '' }}"
                           href="javascript:void(0)">
                            <i data-feather="package"></i><span>{{ __('app.stock_management') }}</span>
                        </a>
                        <ul class="nav-submenu menu-content" style="display: {{ in_array(Route::currentRouteName(), ['stock.in','stock.out','stock.history','debts.index']) ? 'block' : 'none' }};">
                            <li>
                                <a href="{{ route('stock.in') }}"
                                   class="{{ Route::currentRouteName() == 'stock.in' ? 'active' : '' }}">
                                    <i data-feather="arrow-down-circle"></i> {{ __('app.stock_in') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('stock.out') }}"
                                   class="{{ Route::currentRouteName() == 'stock.out' ? 'active' : '' }}">
                                    <i data-feather="arrow-up-circle"></i> {{ __('app.stock_out') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('stock.history') }}"
                                   class="{{ Route::currentRouteName() == 'stock.history' ? 'active' : '' }}">
                                    <i data-feather="clock"></i> {{ __('app.history') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('debts.index') }}"
                                   class="{{ Route::currentRouteName() == 'debts.index' ? 'active' : '' }}">
                                    <i data-feather="credit-card"></i> {{ __('app.debts') }}
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Administration (Admin only) --}}
                    @role('Admin')
                    <li class="dropdown">
                        <a class="nav-link menu-title {{ in_array(Route::currentRouteName(), ['users.index','users.create','users.edit']) ? 'active' : '' }}"
                           href="javascript:void(0)">
                            <i data-feather="settings"></i><span>{{ __('app.administration') }}</span>
                        </a>
                        <ul class="nav-submenu menu-content" style="display: {{ in_array(Route::currentRouteName(), ['users.index','users.create','users.edit']) ? 'block' : 'none' }};">
                            <li>
                                <a href="{{ route('users.index') }}"
                                   class="{{ in_array(Route::currentRouteName(), ['users.index','users.create','users.edit']) ? 'active' : '' }}">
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
