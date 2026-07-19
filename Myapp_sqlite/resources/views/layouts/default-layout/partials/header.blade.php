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
            <li style="position:relative;">
                <form class="form-inline search-form" onsubmit="return false;">
                    <div class="search-bg">
                        <i class="fa fa-search"></i>
                        <input class="form-control-plaintext"
                            id="global-search-input"
                            placeholder="{{ __('app.search') }}"
                            autocomplete="off">
                    </div>
                </form>
                <span class="d-sm-none mobile-search search-bg"><i class="fa fa-search"></i></span>

                {{-- Dropdown Results --}}
                <div id="global-search-results"
                    style="display:none; position:absolute; top:100%; left:0;
                            width:360px; background:#fff; border:1px solid #e6edef;
                            border-radius:8px; box-shadow:0 4px 20px rgba(0,0,0,0.1);
                            z-index:9999; max-height:400px; overflow-y:auto;">
                </div>
            </li>
        </ul>
    </div>
    <div class="nav-right col pull-right right-menu p-0">
      <ul class="nav-menus">
        {{-- <li><a class="text-dark" href="#!" ><i data-feather="maximize"></i></a></li> --}}

        <li class="onhover-dropdown">
          <div class="notification-box">
              <i data-feather="bell"></i>
              @php $lowStockCount = \App\Models\Product::whereColumn('quantity', '<=', 'minimum_quantity')->count(); @endphp
              @if($lowStockCount > 0)
                  <span class="dot-animated"></span>
              @endif
          </div>
          <ul class="notification-dropdown onhover-show-div low-stock-dropdown">
              <li class="low-stock-head">
                  <h6>{{ __('app.low_stock_alerts') }}</h6>
                  <span class="low-stock-count">{{ $lowStockCount }}</span>
              </li>
              @php
                  $lowStockProducts = \App\Models\Product::whereColumn('quantity', '<=', 'minimum_quantity')
                      ->latest()->take(5)->get();
              @endphp
              @forelse($lowStockProducts as $product)
              @php
                  $minimumQuantity = (float) $product->minimum_quantity;
                  $quantity = (float) $product->quantity;
                  $stockPercent = $minimumQuantity > 0 ? min(100, max(0, ($quantity / $minimumQuantity) * 100)) : 0;
              @endphp
              <li class="low-stock-item">
                  <a href="{{ route('products.edit', $product) }}" class="low-stock-product">
                      <span class="low-stock-icon">
                          <i data-feather="alert-triangle"></i>
                      </span>
                      <div class="low-stock-body">
                          <div class="low-stock-row">
                              <span class="low-stock-name">{{ $product->name }}</span>
                              <span class="low-stock-values">{{ $product->quantity }} / {{ $product->minimum_quantity }}</span>
                          </div>
                          <div class="low-stock-meta">
                              {{ __('app.quantity') }} / {{ __('app.minimum_quantity') }}
                          </div>
                          <div class="low-stock-progress" aria-hidden="true">
                              <span style="width: {{ $stockPercent }}%;"></span>
                          </div>
                      </div>
                  </a>
                  <a href="{{ route('stock.in') }}" class="low-stock-action">{{ __('app.add_stock') }}</a>
              </li>
              @empty
              <li class="low-stock-empty">
                  <i data-feather="check-circle"></i>
                  <p>{{ __('app.no_low_stock') }}</p>
              </li>
              @endforelse
              @if($lowStockCount > 5)
              <li class="low-stock-footer">
                  <a href="{{ route('products.index') }}">
                      {{ __('app.see_all_alerts', ['count' => $lowStockCount]) }}
                  </a>
              </li>
              @endif
          </ul>
        </li>
        {{-- <li>
            <div class="mode"><i class="fa fa-moon-o"></i></div>
        </li> --}}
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

@push('scripts')
<script>
(function () {
    const input   = document.getElementById('global-search-input');
    const results = document.getElementById('global-search-results');

    if (!input) return;

    let timer;

    const icons = {
        product:  'box',
        category: 'tag',
        texture:  'grid',
        user:     'user',
        debt:     'credit-card',
        stock:    'archive',
    };

    const labels = {
        product:  '{{ __("app.products") }}',
        category: '{{ __("app.categories") }}',
        texture:  '{{ __("app.textures") }}',
        user:     '{{ __("app.users") }}',
        debt:     '{{ __("app.debts") }}',
        stock:    '{{ __("app.history") }}',
    };

    input.addEventListener('input', function () {
        clearTimeout(timer);
        const q = this.value.trim();

        if (q.length < 2) {
            results.style.display = 'none';
            results.innerHTML = '';
            return;
        }

        timer = setTimeout(() => {
            fetch(`{{ route('search') }}?q=${encodeURIComponent(q)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                if (!data.length) {
                    results.innerHTML = `
                        <div style="padding:16px; text-align:center; color:#aaa;">
                            {{ __('app.no_results') }}
                        </div>`;
                    results.style.display = 'block';
                    return;
                }

                // Group by type
                const grouped = {};
                data.forEach(item => {
                    if (!grouped[item.type]) grouped[item.type] = [];
                    grouped[item.type].push(item);
                });

                let html = '';
                Object.keys(grouped).forEach(type => {
                    html += `
                        <div style="padding:8px 14px 4px; font-size:11px;
                                    font-weight:700; color:#aaa; text-transform:uppercase;
                                    letter-spacing:1px;">
                            ${labels[type] || type}
                        </div>`;
                    grouped[type].forEach(item => {
                        html += `
                            <a href="${item.url}"
                               style="display:flex; align-items:center; gap:10px;
                                      padding:10px 14px; text-decoration:none;
                                      color:#2b2b2b; border-bottom:1px solid #f4f4f4;
                                      transition:background .15s;"
                               onmouseover="this.style.background='#f8f9fa'"
                               onmouseout="this.style.background='transparent'">
                                <span style="width:32px;height:32px; border-radius:50%;
                                             background:#f0f3ff; display:flex;
                                             align-items:center;justify-content:center;flex-shrink:0;">
                                    <i data-feather="${item.icon}" style="width:15px;height:15px;color:#5867dd;"></i>
                                </span>
                                <span>
                                    <span style="display:block;font-size:13px;font-weight:600;">
                                        ${item.label}
                                    </span>
                                    <span style="display:block;font-size:11px;color:#aaa;">
                                        ${item.sub}
                                    </span>
                                </span>
                            </a>`;
                    });
                });

                results.innerHTML = html;
                results.style.display = 'block';

                // Re-render feather icons
                if (typeof feather !== 'undefined') feather.replace();
            });
        }, 300);
    });

    // إخفاء النتائج عند الضغط خارجها
    document.addEventListener('click', function (e) {
        if (!input.contains(e.target) && !results.contains(e.target)) {
            results.style.display = 'none';
        }
    });
})();
</script>
@endpush
