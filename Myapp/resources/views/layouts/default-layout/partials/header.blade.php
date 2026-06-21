<div class="page-main-header">
  <div class="main-header-right row m-0">
    <div class="main-header-left">
        <div class="main-header-left p-0">
  <div class="logo-wrapper">
    <a href="{{ route('dashboard') }}">
      <span class="riad-stone-logo">RIAD STONE</span>
    </a>
  </div>
  <div class="dark-logo-wrapper">
    <a href="{{ route('dashboard') }}">
      <span class="riad-stone-logo">RIAD STONE</span>
    </a>
  </div>
</div>
      <div class="toggle-sidebar"><i class="status_toggle middle" data-feather="align-center" id="sidebar-toggle">    </i></div>
    </div>
    <div class="left-menu-header col">
      <ul>
        <li>
          <form class="form-inline search-form">
            <div class="search-bg"><i class="fa fa-search"></i>
              <input class="form-control-plaintext" placeholder="{{ __('app.search') }}">
            </div>
          </form>
          <span class="d-sm-none mobile-search search-bg"><i class="fa fa-search"></i></span>
        </li>
      </ul>
    </div>
    <div class="nav-right col pull-right right-menu p-0">
      <ul class="nav-menus">
        <li><a class="text-dark" href="#!" onclick="javascript:toggleFullScreen()"><i data-feather="maximize"></i></a></li>

        <li class="onhover-dropdown">
          <div class="notification-box">
              <i data-feather="bell"></i>
              @php $lowStockCount = \App\Models\Product::whereColumn('quantity', '<=', 'minimum_quantity')->count(); @endphp
              @if($lowStockCount > 0)
                  <span class="dot-animated"></span>
              @endif
          </div>
          <ul class="notification-dropdown onhover-show-div">
              <li>
                  <p class="f-w-700 mb-0">
                      {{ __('app.low_stock_alerts') }}
                      <span class="pull-right badge badge-danger badge-pill">{{ $lowStockCount }}</span>
                  </p>
              </li>
              @php
                  $lowStockProducts = \App\Models\Product::whereColumn('quantity', '<=', 'minimum_quantity')
                      ->latest()->take(5)->get();
              @endphp
              @forelse($lowStockProducts as $product)
              <li class="noti-danger">
                  <div class="media">
                      <span class="notification-bg bg-light-danger">
                          <i data-feather="alert-triangle"></i>
                      </span>
                      <div class="media-body">
                          <p>{{ $product->name }}</p>
                          <span>{{ __('app.quantity') }}: {{ $product->quantity }} / {{ __('app.minimum_quantity') }}: {{ $product->minimum_quantity }}</span>
                      </div>
                      <a href="{{ route('stock.in') }}" class="f-12 text-danger">{{ __('app.add_stock') }}</a>
                  </div>
              </li>
              @empty
              <li class="text-center text-muted">
                  <p class="mb-0">{{ __('app.no_low_stock') }}</p>
              </li>
              @endforelse
              @if($lowStockCount > 5)
              <li class="text-center">
                  <a class="f-w-700" href="{{ route('products.index') }}">
                      {{ __('app.see_all_alerts', ['count' => $lowStockCount]) }}
                  </a>
              </li>
              @endif
          </ul>
        </li>
        <li>
            <div class="mode"><i class="fa fa-moon-o"></i></div>
        </li>
        <li class="onhover-dropdown">
          <div class="d-flex align-items-center" style="cursor:pointer; gap:6px;">
              <i data-feather="globe"></i>
              <span class="f-w-600">{{ strtoupper(app()->getLocale()) }}</span>
          </div>
          <ul class="profile-dropdown onhover-show-div">
              <li>
                  <a href="{{ route('lang.switch', 'fr') }}" class="d-flex align-items-center justify-content-between">
                      <span>🇫🇷 Français</span>
                      @if(app()->getLocale() == 'fr')
                          <i data-feather="check" class="font-primary" style="width:16px;height:16px;"></i>
                      @endif
                  </a>
              </li>
              <li>
                  <a href="{{ route('lang.switch', 'en') }}" class="d-flex align-items-center justify-content-between">
                      <span>🇬🇧 English</span>
                      @if(app()->getLocale() == 'en')
                          <i data-feather="check" class="font-primary" style="width:16px;height:16px;"></i>
                      @endif
                  </a>
              </li>
              <li>
                  <a href="{{ route('lang.switch', 'ar') }}" class="d-flex align-items-center justify-content-between">
                      <span>🇲🇦 العربية</span>
                      @if(app()->getLocale() == 'ar')
                          <i data-feather="check" class="font-primary" style="width:16px;height:16px;"></i>
                      @endif
                  </a>
              </li>
          </ul>
      </li>
        <li class="onhover-dropdown p-0">
          <div class="d-flex align-items-center" style="cursor:pointer; gap:8px;">
              <img class="img-fluid rounded-circle" style="width:32px;height:32px;object-fit:cover;"
                   src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : asset('assets/images/user/7.jpg') }}"
                   alt="{{ auth()->user()->name }}" />
              <span class="f-w-600">{{ auth()->user()->name }}</span>
          </div>
          <ul class="profile-dropdown onhover-show-div">
              <li>
                  <a href="{{ route('profile.edit') }}" class="d-flex align-items-center" style="gap:8px;">
                      <i data-feather="user" style="width:16px;height:16px;"></i>
                      <span class="f-12">{{ __('app.profile') }}</span>
                  </a>
              </li>
              <li>
                  <a href="#" onclick="event.preventDefault(); document.getElementById('header-logout-form').submit();" class="d-flex align-items-center" style="gap:8px;">
                      <i data-feather="log-out" style="width:16px;height:16px;"></i>
                      <span class="f-12">{{ __('app.logout') }}</span>
                  </a>
                  <form id="header-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                      @csrf
                  </form>
              </li>
          </ul>
        </li>
      </ul>
    </div>
    <div class="d-lg-none mobile-toggle pull-right w-auto"><i data-feather="more-horizontal"></i></div>
  </div>
</div>