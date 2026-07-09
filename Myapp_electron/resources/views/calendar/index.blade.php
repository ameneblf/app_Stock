@extends('layouts.default-layout.master')

@section('title', __('app.calendar'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/calendar.css') }}">
<style>
    #calendar { height: 700px; }

    /* ── Legend ── */
    .calendar-legend {
        display: flex;
        gap: 18px;
        align-items: center;
        flex-wrap: wrap;
        padding: 10px 0 14px 0;
        border-bottom: 1px solid #f1f1f1;
        margin-bottom: 16px;
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 500;
        color: #444;
    }
    .legend-dot {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* ── Controls ── */
    #menu-navi {
        padding: 10px 0;
        border-bottom: 1px solid #f1f1f1;
        margin-bottom: 16px;
    }
    #renderRange {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-left: 8px;
    }

    /* View buttons active state */
    .view-btn.active,
    .view-btn:focus {
        background-color: #5867dd !important;
        border-color: #5867dd !important;
        color: #fff !important;
    }

    /* ── Detail Popup ── */
    .cal-detail-popup {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        padding: 24px 28px;
        z-index: 9999;
        min-width: 320px;
        max-width: 440px;
        display: none;
    }
    .cal-detail-popup.show { display: block; }
    .cal-detail-popup h6 {
        font-weight: 700;
        font-size: 15px;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f1f1;
    }
    .cal-detail-popup table { width: 100%; }
    .cal-detail-popup table tr td {
        padding: 5px 0;
        vertical-align: middle;
    }
    .cal-detail-popup table td:first-child {
        color: #888;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding-right: 16px;
        white-space: nowrap;
    }
    .cal-detail-popup table td:last-child {
        font-weight: 500;
        font-size: 13px;
        color: #333;
    }
    .cal-detail-close {
        position: absolute;
        top: 12px;
        right: 16px;
        cursor: pointer;
        font-size: 20px;
        color: #aaa;
        background: none;
        border: none;
        line-height: 1;
        transition: color .2s;
    }
    .cal-detail-close:hover { color: #333; }

    .cal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.25);
        z-index: 9998;
        display: none;
        backdrop-filter: blur(2px);
    }
    .cal-overlay.show { display: block; }
    outline-primary:focus, .btn-outline-primary:active, .btn-outline-primary.active {
        color: white !important;
        background-color: #17433b !important;
        border-color: #17433b !important;
    }
    fa fa-chevron-left:hover, .fa fa-chevron-right:hover {
        color: #ffffff!important;
    }
    
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.calendar') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ __('app.calendar') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body calendar-basic">

                    {{-- مطلوب من app.js --}}
                    <div id="lnb" style="display:none;">
                        <div class="lnb-calendars" id="lnb-calendars">
                            <div class="lnb-calendars-d1" id="calendarList"></div>
                        </div>
                    </div>

                    {{-- Legend --}}
                    <div class="calendar-legend mb-3">
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#51bb25;"></div>
                            <span>{{ __('app.stock_in') }}</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#dc3545;"></div>
                            <span>{{ __('app.stock_out') }}</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#ffc107;"></div>
                            <span>{{ __('app.low_stock') }}</span>
                        </div>
                    </div>

                    {{-- Controls --}}
                    <div id="menu" class="mb-3">
                        <div id="menu-navi" class="d-flex align-items-center gap-2 flex-wrap">

                            {{-- Today + Arrows --}}
                            <div class="d-flex align-items-center gap-1">
                                <button class="btn btn-primary btn-sm move-today"
                                        type="button" data-action="move-today">
                                    {{ __('app.today') }}
                                </button>
                                <button class="btn btn-outline-primary btn-sm move-day "
                                        type="button" data-action="move-prev"
                                        style="width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center; ">
                                    <i class="fa fa-chevron-left" style="color:#24695c" data-action="move-prev"></i>
                                </button>
                                <button class="btn btn-outline-primary btn-sm move-day"
                                        type="button" data-action="move-next"
                                        style="width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;">
                                    <i class="fa fa-chevron-right" style="color:#24695c" data-action="move-next"></i>
                                </button>
                            </div>

                            {{-- Current range --}}
                            <strong id="renderRange" style="font-size:16px; color:#333;"></strong>

                            {{-- View toggle --}}
                            <div class="ms-auto">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-primary view-btn"
                                            data-action="toggle-monthly">
                                        <i class="fa fa-th me-1"></i>{{ __('app.monthly') }}
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary view-btn"
                                            data-action="toggle-weekly">
                                        <i class="fa fa-th-large me-1"></i>{{ __('app.weekly') }}
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary view-btn"
                                            data-action="toggle-daily">
                                        <i class="fa fa-bars me-1"></i>{{ __('app.daily') }}
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                    {{-- Calendar --}}
                    <div id="calendar"></div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Detail Popup --}}
<div class="cal-overlay" id="cal-overlay"></div>
<div class="cal-detail-popup" id="cal-detail-popup">
    <button class="cal-detail-close" id="cal-detail-close">&times;</button>
    <h6 id="cal-detail-title"></h6>
    <table id="cal-detail-body" style="width:100%;"></table>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/calendar/tui-code-snippet.min.js') }}"></script>
<script src="{{ asset('assets/js/calendar/tui-time-picker.min.js') }}"></script>
<script src="{{ asset('assets/js/calendar/tui-date-picker.min.js') }}"></script>
<script src="{{ asset('assets/js/calendar/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/calendar/tui-calendar.js') }}"></script>

<script>
moment.locale('{{ app()->getLocale() === 'ar' ? 'ar' : (app()->getLocale() === 'fr' ? 'fr' : 'en') }}');
(function () {
    // ── البيانات من Laravel ───────────────────────────────────────────────────
    var events = {!! $events !!};

    // ── إنشاء الـ Calendar ────────────────────────────────────────────────────
    var cal = new tui.Calendar('#calendar', {
        defaultView: 'month',
        useCreationPopup: false,
        useDetailPopup: false,
        isReadOnly: true,
        calendars: [
            { id: 'IN',  name: '{{ __('app.stock_in') }}',  bgColor: '#51bb25', borderColor: '#3d8f1c', color: '#fff' },
            { id: 'OUT', name: '{{ __('app.stock_out') }}', bgColor: '#dc3545', borderColor: '#a71d2a', color: '#fff' },
            { id: 'LOW', name: '{{ __('app.low_stock') }}', bgColor: '#ffc107', borderColor: '#d39e00', color: '#212529' },
        ],
    });

    // ── إضافة الأحداث ─────────────────────────────────────────────────────────
    cal.createSchedules(events);

    // ── renderRange ───────────────────────────────────────────────────────────
    function setRenderRange() {
        var viewName = cal.getViewName();
        var html = '';
        if (viewName === 'day') {
            html = moment([
                cal.getDate().getFullYear(),
                cal.getDate().getMonth(),
                cal.getDate().getDate()
            ]).format('DD MMM YYYY');
        } else if (viewName === 'month') {
            html = moment([
                cal.getDate().getFullYear(),
                cal.getDate().getMonth(),
                1
            ]).format('MMMM YYYY');
        } else {
            html = moment(cal.getDateRangeStart().getTime()).format('DD MMM')
                 + ' – '
                 + moment(cal.getDateRangeEnd().getTime()).format('DD MMM YYYY');
        }
        document.getElementById('renderRange').innerHTML = html;
    }

    setRenderRange();

    // ── Navigation ────────────────────────────────────────────────────────────
    document.getElementById('menu-navi').addEventListener('click', function (e) {
        var btn = e.target.closest('[data-action]');
        if (!btn) return;
        var action = btn.getAttribute('data-action');

        if (action === 'move-prev')  { cal.prev(); }
        if (action === 'move-next')  { cal.next(); }
        if (action === 'move-today') { cal.today(); }

        if (action === 'toggle-monthly') { cal.changeView('month', true); }
        if (action === 'toggle-weekly')  { cal.changeView('week', true); }
        if (action === 'toggle-daily')   { cal.changeView('day', true); }

        // active class على الأزرار
        document.querySelectorAll('.view-btn').forEach(function (b) {
            b.classList.toggle('active', b.getAttribute('data-action') === action);
        });

        setRenderRange();
    });

    // ── Detail Popup ──────────────────────────────────────────────────────────
    var popup  = document.getElementById('cal-detail-popup');
    var overlay = document.getElementById('cal-overlay');

    function closePopup() {
        popup.classList.remove('show');
        overlay.classList.remove('show');
    }

    document.getElementById('cal-detail-close').addEventListener('click', closePopup);
    overlay.addEventListener('click', closePopup);

    cal.on('clickSchedule', function (e) {
        var s   = e.schedule;
        var raw = s.raw || {};
        var rows = '';

        document.getElementById('cal-detail-title').textContent = s.title;

        if (raw.type === 'IN') {
            rows += row('{{ __('app.movement_type') }}', '<span class="badge badge-light-success">{{ __('app.in') }}</span>');
            rows += row('{{ __('app.product') }}',       raw.product);
            rows += row('{{ __('app.quantity') }}',      raw.quantity);
            rows += row('{{ __('app.bon_entree') }}',    raw.bon);
            rows += row('{{ __('app.user') }}',          raw.user);
        } else if (raw.type === 'OUT') {
            rows += row('{{ __('app.movement_type') }}', '<span class="badge badge-light-danger">{{ __('app.out') }}</span>');
            rows += row('{{ __('app.product') }}',       raw.product);
            rows += row('{{ __('app.quantity') }}',      raw.quantity);
            rows += row('{{ __('app.bon_sortie') }}',    raw.bon);
            rows += row('{{ __('app.block_number') }}',  raw.block);
            rows += row('{{ __('app.price_total') }}',   raw.price_total);
            rows += row('{{ __('app.price_paid') }}',    raw.price_paid);
            rows += row('{{ __('app.price_rest') }}',    raw.price_rest);
            rows += row('{{ __('app.user') }}',          raw.user);
        } else if (raw.type === 'LOW') {
            rows += row('{{ __('app.product') }}',       raw.product);
            rows += row('{{ __('app.quantity') }}',      raw.stock);
            rows += row('{{ __('app.minimum_quantity') }}', raw.min);
        }

        document.getElementById('cal-detail-body').innerHTML = rows;
        popup.classList.add('show');
        overlay.classList.add('show');
    });

    function row(label, value) {
        return '<tr><td>' + label + '</td><td>' + (value ?? '—') + '</td></tr>';
    }

    // ── Resize ────────────────────────────────────────────────────────────────
    window.addEventListener('resize', tui.util.throttle(function () {
        cal.render();
    }, 50));

    // ── calendarList (مطلوب من الـ template) ─────────────────────────────────
    var calendarList = document.getElementById('calendarList');
    if (calendarList) {
        calendarList.innerHTML = '';
    }

})();
</script>
@endpush