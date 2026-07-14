@extends('layouts.default-layout.master')

@section('title', __('app.dashboard'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/chartist.css') }}">
<style>
    .dashboard-stat-grid > [class*="col-"] {
        display: flex;
    }

    .dashboard-stat-grid .card {
        width: 100%;
    }

    .dashboard-stat-card {
        min-height: 104px;
        display: flex;
        align-items: center;
        overflow: hidden;
        padding: 20px 28px;
    }

    .dashboard-stat-card .static-top-widget {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .dashboard-stat-card .align-self-center {
        width: 42px;
        min-width: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dashboard-stat-card .align-self-center svg {
        width: 30px;
        height: 30px;
    }

    .dashboard-stat-card .media-body {
        min-width: 0;
        position: relative;
        z-index: 1;
    }

    .dashboard-stat-label {
        display: block;
        max-width: 190px;
        font-size: 14px;
        line-height: 1.25;
        font-weight: 700;
        white-space: normal;
    }

    .dashboard-stat-value {
        display: block;
        margin-top: 4px;
        font-size: 28px;
        line-height: 1.1;
        font-weight: 800;
        letter-spacing: 0;
        white-space: nowrap;
    }

    .dashboard-stat-card .icon-bg {
        opacity: .18;
        transform: scale(.92);
    }

    .dashboard-stat-card .mad-currency-bg {
        font-size: 62px;
        line-height: 1;
        opacity: .14;
    }

    @media (max-width: 575.98px) {
        .dashboard-stat-card {
            min-height: 104px;
            padding: 18px 22px;
        }

        .dashboard-stat-value {
            font-size: 25px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.dashboard') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">{{ __('app.dashboard') }}</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row dashboard-stat-grid">
        <div class="col-md-4 col-sm-6">
            <div class="card o-hidden border-0">
                <div class="bg-primary b-r-4 card-body dashboard-stat-card">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="box"></i></div>
                        <div class="media-body">
                            <span class="m-0 dashboard-stat-label">{{ __('app.total_products') }}</span>
                            <h4 class="mb-0 counter num-ltr dashboard-stat-value">{{ $totalProducts }}</h4>
                            <i class="icon-bg" data-feather="box"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="card o-hidden border-0">
                <div class="bg-secondary b-r-4 card-body dashboard-stat-card">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="tag"></i></div>
                        <div class="media-body">
                            <span class="m-0 dashboard-stat-label">{{ __('app.total_categories') }}</span>
                            <h4 class="mb-0 counter num-ltr dashboard-stat-value">{{ $totalCategories }}</h4>
                            <i class="icon-bg" data-feather="tag"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="card o-hidden border-0">
                <div class="bg-secondary b-r-4 card-body dashboard-stat-card">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="alert-triangle"></i></div>
                        <div class="media-body">
                            <span class="m-0 dashboard-stat-label">{{ __('app.low_stock') }}</span>
                            <h4 class="mb-0 counter num-ltr dashboard-stat-value">{{ $lowStock }}</h4>
                            <i class="icon-bg" data-feather="alert-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stock Out Finance Widgets --}}
    <div class="row dashboard-stat-grid">
        <div class="col-md-4 col-sm-6">
            <div class="card o-hidden border-0">
                <div class="bg-primary b-r-4 card-body dashboard-stat-card">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><span class="mad-currency-icon">DH</span></div>
                        <div class="media-body">
                            <span class="m-0 dashboard-stat-label">{{ __('app.stock_out_total_price') }}</span>
                            <h4 class="mb-0 num-ltr dashboard-stat-value" title="{{ number_format($stockOutTotalPrice, 2, ',', ' ') }}">
                                {{ $stockOutTotalPriceShort }}
                            </h4>
                            <span class="icon-bg mad-currency-bg">DH</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="card o-hidden border-0">
                <div class="bg-secondary b-r-4 card-body dashboard-stat-card">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="credit-card"></i></div>
                        <div class="media-body">
                            <span class="m-0 dashboard-stat-label">{{ __('app.stock_out_paid_price') }}</span>
                            <h4 class="mb-0 num-ltr dashboard-stat-value" title="{{ number_format($stockOutPaidPrice, 2, ',', ' ') }}">
                                {{ $stockOutPaidPriceShort }}
                            </h4>
                            <i class="icon-bg" data-feather="credit-card"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="card o-hidden border-0">
                <div class="bg-primary b-r-4 card-body dashboard-stat-card">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="clock"></i></div>
                        <div class="media-body">
                            <span class="m-0 dashboard-stat-label">{{ __('app.stock_out_rest_price') }}</span>
                            <h4 class="mb-0 num-ltr dashboard-stat-value" title="{{ number_format($stockOutRestPrice, 2, ',', ' ') }}">
                                {{ $stockOutRestPriceShort }}
                            </h4>
                            <i class="icon-bg" data-feather="clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Chart --}}
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.stock_movement_chart') }}</h5>
                </div>
                <div class="card-body">
                    <div id="stock-movement-chart" style="height: 300px;"></div>
                </div>
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="col-xl-4">
            <div class="card card-activity">
                <div class="card-header">
                    <h5>{{ __('app.recent_activity') }}</h5>
                </div>
                <div class="card-body">
                    <ul class="crm-activity">
                        @forelse($recentMovements as $movement)
                        <li class="media">
                            @if($movement->type === 'IN')
                                <span class="me-3 font-primary">{{ substr($movement->product->name ?? '?', 0, 1) }}</span>
                            @else
                                <span class="me-3 font-secondary">{{ substr($movement->product->name ?? '?', 0, 1) }}</span>
                            @endif
                            <div class="align-self-center media-body">
                                <h6 class="mt-0">
                                    {{ $movement->type === 'IN' ? __('app.stock_in') : __('app.stock_out') }}
                                    — {{ $movement->quantity }} {{ __('app.product') }}: {{ $movement->product->name ?? '—' }}
                                </h6>
                                <ul class="dates">
                                    <li>{{ $movement->created_at->format('d M Y') }}</li>
                                    <li>{{ $movement->created_at->diffForHumans() }}</li>
                                </ul>
                            </div>
                        </li>
                        @empty
                        <li class="text-center text-muted py-3">{{ __('app.no_activity') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Stock Movements Table --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.recent_movements') }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('app.date') }}</th>
                                    <th>{{ __('app.product') }}</th>
                                    <th>{{ __('app.movement_type') }}</th>
                                    <th>{{ __('app.quantity') }}</th>
                                    <th>{{ __('app.before') }}</th>
                                    <th>{{ __('app.after') }}</th>
                                    <th>{{ __('app.user') }}</th>
                                    <th>{{ __('app.reason') }}</th>
                                </tr>
                            </thead>
                            <tbody>
    @forelse($recentMovements as $movement)
    <tr>
        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
        <td>{{ $movement->product->name ?? '—' }}</td>
        <td>
            @if($movement->type === 'IN')
                <span class="badge badge-light-success">{{ __('app.in') }}</span>
            @elseif($movement->type === 'OUT')
                <span class="badge badge-light-danger">{{ __('app.out') }}</span>
            @else
                <span class="badge badge-light-warning">{{ __('app.adjustment') }}</span>
            @endif
        </td>
        <td>{{ $movement->quantity }}</td>
        <td>{{ $movement->stock_before }}</td>
        <td>{{ $movement->stock_after }}</td>
        <td>{{ $movement->user->name ?? '—' }}</td>
        <td>{{ $movement->reason ?? '—' }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="8" class="text-center text-muted">{{ __('app.no_movements_yet') }}</td>
    </tr>
    @endforelse
</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/counter/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('assets/js/counter/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('assets/js/counter/counter-custom.js') }}"></script>
<script src="{{ asset('assets/js/chart/apex-chart/apex-chart.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var labels  = @json($chartLabels);
        var inData  = @json($chartIn);
        var outData = @json($chartOut);

        var options = {
            chart: {
                type: 'line',
                height: 300,
                toolbar: { show: false }
            },
            series: [
                { name: '{{ __('app.stock_in') }}',  data: inData },
                { name: '{{ __('app.stock_out') }}', data: outData }
            ],
            xaxis: {
                categories: labels
            },
            colors: ['#51bb25', '#dc3545'],
            stroke: {
                curve: 'smooth',
                width: 3
            },
            yaxis: {
                labels: {
                    formatter: function (val) {
                        return Math.round(val);
                    }
                }
            },
            legend: {
                position: 'top'
            },
            tooltip: {
                shared: true,
                intersect: false
            }
        };

        var chart = new ApexCharts(document.querySelector("#stock-movement-chart"), options);
        chart.render();
    });
</script>
@endpush
