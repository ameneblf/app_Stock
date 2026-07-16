@extends('layouts.default-layout.master')

@section('title', __('app.calendar'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/calendar.css') }}">
<style>
    .calendar-shell {
        border: 1px solid #e7edf3;
        box-shadow: 0 10px 28px rgba(22, 31, 45, 0.06);
    }

    .calendar-shell .card-body {
        padding: 0;
    }

    .calendar-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-bottom: 1px solid #e7edf3;
        background: #f8fafc;
    }

    .calendar-nav,
    .calendar-view-toggle {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .calendar-icon-btn,
    .calendar-today-btn,
    .calendar-view-btn {
        height: 36px;
        border-radius: 6px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        line-height: 1;
    }

    .calendar-icon-btn {
        width: 36px;
        padding: 0;
        gap: 0;
    }

    .calendar-today-btn {
        padding: 0 16px;
    }

    .calendar-view-btn {
        min-width: 92px;
    }

    .calendar-view-btn.is-active {
        background: #6B4F3A !important;
        border-color: #6B4F3A !important;
        color: #fff !important;
    }

    .calendar-range {
        min-width: 210px;
        color: #1f2937;
        font-size: 20px;
        font-weight: 800;
        line-height: 1.2;
        text-align: center;
    }

    .calendar-insights {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0;
        border-bottom: 1px solid #e7edf3;
        background: #fff;
    }

    .calendar-insight {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 22px;
        border-right: 1px solid #e7edf3;
    }

    .calendar-insight:last-child {
        border-right: 0;
    }

    .calendar-insight-icon {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 17px;
        flex: 0 0 auto;
    }

    .calendar-insight-icon-warm {
        background: #9f714a;
    }

    .calendar-insight-icon-deep {
        background: #C2A99A;
    }

    .calendar-toolbar .fa,
    .calendar-insight-icon .fa {
        font-family: FontAwesome !important;
        font-weight: normal;
        line-height: 1;
        color: inherit;
    }

    .calendar-toolbar .btn-outline-primary {
        color: #6B4F3A !important;
        border-color: #6B4F3A !important;
    }

    .calendar-toolbar .btn-outline-primary .fa {
        color: #6B4F3A !important;
    }

    .calendar-toolbar .btn-outline-primary:hover,
    .calendar-toolbar .btn-outline-primary:focus,
    .calendar-toolbar .btn-outline-primary.is-active {
        background: #6B4F3A !important;
        border-color: #6B4F3A !important;
        color: #fff !important;
    }

    .calendar-toolbar .btn-outline-primary:hover .fa,
    .calendar-toolbar .btn-outline-primary:focus .fa,
    .calendar-toolbar .btn-outline-primary.is-active .fa {
        color: #fff !important;
    }

    .calendar-toolbar .btn-primary .fa {
        color: #fff !important;
    }

    [dir="rtl"] .calendar-toolbar .fa-chevron-left,
    [dir="rtl"] .calendar-toolbar .fa-chevron-right,
    [dir="rtl"] .calendar-toolbar .fa-list,
    [dir="rtl"] .calendar-toolbar .fa-columns {
        transform: scaleX(-1);
    }

    .calendar-insight small {
        display: block;
        color: #687385;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .calendar-insight strong {
        display: block;
        color: #1f2937;
        font-size: 20px;
        line-height: 1;
    }

    .calendar-surface {
        padding: 18px;
    }

    #calendar {
        min-height: 680px;
        height: calc(100vh - 290px);
    }

    #calendar .tui-full-calendar-layout {
        border: 1px solid #e7edf3;
        border-radius: 8px;
        overflow: hidden;
    }

    #calendar .tui-full-calendar-month-dayname {
        background: #f8fafc;
        color: #4b5563;
        font-weight: 800;
    }

    #calendar .tui-full-calendar-weekday-grid-line,
    #calendar .tui-full-calendar-month-week-item {
        border-color: #e8edf3 !important;
    }

    #calendar .tui-full-calendar-weekday-schedule {
        border-radius: 5px !important;
        padding: 2px 7px !important;
        font-weight: 700;
        box-shadow: 0 3px 8px rgba(22, 31, 45, 0.08);
    }

    #calendar .tui-full-calendar-weekday-schedule-title {
        font-size: 12px !important;
    }

    .cal-detail-popup {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 24px 70px rgba(22, 31, 45, 0.22);
        padding: 0;
        z-index: 9999;
        width: min(460px, calc(100vw - 32px));
        display: none;
        overflow: hidden;
    }

    .cal-detail-popup.show { display: block; }

    .cal-detail-popup h6 {
        margin: 0;
        padding: 18px 48px 18px 22px;
        background: #f8fafc;
        border-bottom: 1px solid #e7edf3;
        color: #1f2937;
        font-weight: 700;
        font-size: 16px;
    }

    .cal-detail-popup table {
        display: block;
        width: calc(100% - 44px);
        margin: 16px 22px 22px;
    }

    .cal-detail-popup table tbody,
    .cal-detail-popup table tr,
    .cal-detail-popup table td {
        display: block;
        width: 100%;
    }

    .cal-detail-popup table tr {
        padding: 10px 0;
    }

    .cal-detail-popup table tr+tr {
        border-top: 1px solid #eef2f6;
    }

    .cal-detail-popup table td {
        padding: 0;
    }

    .cal-detail-popup table td:first-child {
        color: #687385;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: normal;
        margin-bottom: 4px;
    }

    .cal-detail-popup table td:last-child {
        font-weight: 700;
        font-size: 14px;
        color: #1f2937;
        text-align: left;
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .cal-detail-close {
        position: absolute;
        top: 13px;
        right: 14px;
        cursor: pointer;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        font-size: 22px;
        color: #687385;
        background: none;
        border: none;
        line-height: 1;
        transition: color .2s;
    }
    .cal-detail-close:hover { color: #333; }

    .cal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.34);
        z-index: 9998;
        display: none;
        backdrop-filter: blur(2px);
    }

    .cal-overlay.show { display: block; }

    [dir="rtl"] .calendar-insight {
        border-right: 0;
        border-left: 1px solid #e7edf3;
    }

    [dir="rtl"] .calendar-insight:last-child {
        border-left: 0;
    }

    [dir="rtl"] .cal-detail-popup h6 {
        padding: 18px 22px 18px 48px;
    }

    [dir="rtl"] .cal-detail-close {
        right: auto;
        left: 14px;
    }

    [dir="rtl"] .cal-detail-popup table td:last-child {
        text-align: right;
    }

    @media (max-width: 767.98px) {
        .calendar-toolbar {
            align-items: stretch;
        }

        .calendar-range {
            order: -1;
            width: 100%;
            text-align: left;
        }

        [dir="rtl"] .calendar-range {
            text-align: right;
        }

        .calendar-nav,
        .calendar-view-toggle {
            width: 100%;
        }

        .calendar-view-toggle .calendar-view-btn {
            flex: 1 1 0;
            min-width: 0;
        }

        .calendar-insights {
            grid-template-columns: 1fr;
        }

        .calendar-insight {
            border-right: 0;
            border-bottom: 1px solid #e7edf3;
        }

        .calendar-insight:last-child {
            border-bottom: 0;
        }

        #calendar {
            height: 640px;
            min-height: 640px;
        }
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
            <div class="card calendar-shell">
                <div class="card-body calendar-basic">

                    {{-- مطلوب من app.js --}}
                    <div id="lnb" style="display:none;">
                        <div class="lnb-calendars" id="lnb-calendars">
                            <div class="lnb-calendars-d1" id="calendarList"></div>
                        </div>
                    </div>

                    {{-- Controls --}}
                    <div id="menu-navi" class="calendar-toolbar">
                        <div class="calendar-nav">
                            <button class="btn btn-primary calendar-today-btn"
                                    type="button" data-action="move-today">
                                {{ __('app.today') }}
                            </button>
                            <button class="btn btn-outline-primary calendar-icon-btn"
                                    type="button" data-action="move-prev">
                                <i class="fa fa-chevron-left" data-action="move-prev"></i>
                            </button>
                            <button class="btn btn-outline-primary calendar-icon-btn"
                                    type="button" data-action="move-next">
                                <i class="fa fa-chevron-right" data-action="move-next"></i>
                            </button>
                        </div>

                        <strong id="renderRange" class="calendar-range"></strong>

                        <div class="calendar-view-toggle" role="group">
                            <button class="btn btn-outline-primary calendar-view-btn view-btn is-active"
                                    data-action="toggle-monthly">
                                <i class="fa fa-calendar me-1"></i>{{ __('app.monthly') }}
                            </button>
                            <button class="btn btn-outline-primary calendar-view-btn view-btn"
                                    data-action="toggle-weekly">
                                <i class="fa fa-columns me-1"></i>{{ __('app.weekly') }}
                            </button>
                            <button class="btn btn-outline-primary calendar-view-btn view-btn"
                                    data-action="toggle-daily">
                                <i class="fa fa-list me-1"></i>{{ __('app.daily') }}
                            </button>
                        </div>
                    </div>

                    <div class="calendar-insights">
                        <div class="calendar-insight">
                            <span class="calendar-insight-icon bg-primary"><i class="fa fa-arrow-down"></i></span>
                            <div>
                                <small>{{ __('app.stock_in') }}</small>
                                <strong class="num-ltr">{{ $calendarStats['in'] ?? 0 }}</strong>
                            </div>
                        </div>
                        <div class="calendar-insight">
                            <span class="calendar-insight-icon bg-secondary"><i class="fa fa-arrow-up"></i></span>
                            <div>
                                <small>{{ __('app.stock_out') }}</small>
                                <strong class="num-ltr">{{ $calendarStats['out'] ?? 0 }}</strong>
                            </div>
                        </div>
                        <div class="calendar-insight">
                            <span class="calendar-insight-icon calendar-insight-icon-warm"><i class="fa fa-exclamation-triangle"></i></span>
                            <div>
                                <small>{{ __('app.low_stock') }}</small>
                                <strong class="num-ltr">{{ $calendarStats['low'] ?? 0 }}</strong>
                            </div>
                        </div>
                        <div class="calendar-insight">
                            <span class="calendar-insight-icon calendar-insight-icon-deep"><i class="fa fa-calendar-check-o"></i></span>
                            <div>
                                <small>{{ __('app.public_holidays') }}</small>
                                <strong class="num-ltr">{{ $calendarStats['holidays'] ?? 0 }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Calendar --}}
                    <div class="calendar-surface">
                        <div id="calendar"></div>
                    </div>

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
    var calendarLocale = @json($calendarLocale);
    var calendarDayNames = @json($calendarDayNames);

    // ── إنشاء الـ Calendar ────────────────────────────────────────────────────
    var cal = new tui.Calendar('#calendar', {
        defaultView: 'month',
        useCreationPopup: false,
        useDetailPopup: false,
        isReadOnly: true,
        calendars: [
            { id: 'IN',  name: '{{ __('app.stock_in') }}',  bgColor: '#6B4F3A', borderColor: '#C2A99A', color: '#fff' },
            { id: 'OUT', name: '{{ __('app.stock_out') }}', bgColor: '#D4C9B8', borderColor: '#9f714a', color: '#fff' },
            { id: 'LOW', name: '{{ __('app.low_stock') }}', bgColor: '#9f714a', borderColor: '#805538', color: '#fff' },
            { id: 'HOLIDAY', name: '{{ __('app.public_holidays') }}', bgColor: '#C2A99A', borderColor: '#12352f', color: '#ffffff' },
        ],
        month: {
            daynames: calendarDayNames,
        },
        week: {
            daynames: calendarDayNames,
        },
    });

    // ── إضافة الأحداث ─────────────────────────────────────────────────────────
    cal.createSchedules(events);

    // ── renderRange ───────────────────────────────────────────────────────────
    function setRenderRange() {
        var viewName = cal.getViewName();
        var html = '';
        var monthFormatter = new Intl.DateTimeFormat(calendarLocale, { month: 'long', year: 'numeric' });
        var dayFormatter = new Intl.DateTimeFormat(calendarLocale, { day: '2-digit', month: 'short', year: 'numeric' });
        var shortDayFormatter = new Intl.DateTimeFormat(calendarLocale, { day: '2-digit', month: 'short' });

        if (viewName === 'day') {
            html = dayFormatter.format(new Date(
                cal.getDate().getFullYear(),
                cal.getDate().getMonth(),
                cal.getDate().getDate()
            ));
        } else if (viewName === 'month') {
            html = monthFormatter.format(new Date(
                cal.getDate().getFullYear(),
                cal.getDate().getMonth(),
                1
            ));
        } else {
            html = shortDayFormatter.format(new Date(cal.getDateRangeStart().getTime()))
                 + ' – '
                 + dayFormatter.format(new Date(cal.getDateRangeEnd().getTime()));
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

        if (action.indexOf('toggle-') === 0) {
            document.querySelectorAll('.view-btn').forEach(function (b) {
                b.classList.toggle('is-active', b.getAttribute('data-action') === action);
            });
        }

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
            rows += row('{{ __('app.bon_commande') }}',  raw.order_note);
            rows += row('{{ __('app.block_number') }}',  raw.block);
            rows += row('{{ __('app.price_total') }}',   raw.price_total);
            rows += row('{{ __('app.price_paid') }}',    raw.price_paid);
            rows += row('{{ __('app.price_rest') }}',    raw.price_rest);
            rows += row('{{ __('app.user') }}',          raw.user);
        } else if (raw.type === 'LOW') {
            rows += row('{{ __('app.product') }}',       raw.product);
            rows += row('{{ __('app.quantity') }}',      raw.stock);
            rows += row('{{ __('app.minimum_quantity') }}', raw.min);
        } else if (raw.type === 'HOLIDAY') {
            rows += row('{{ __('app.type') }}', raw.kind);
            rows += row('{{ __('app.name') }}', raw.name);
            rows += row('{{ __('app.date') }}', raw.date);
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
