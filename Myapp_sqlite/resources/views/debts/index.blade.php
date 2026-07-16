@extends('layouts.default-layout.master')

@section('title', __('app.debts'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatable-extension.css') }}">
<style>
    .receivable-stat-grid > [class*="col-"] {
        display: flex;
    }

    .receivable-stat-grid .card {
        width: 100%;
    }

    .receivable-stat-card {
        min-height: 104px;
        display: flex;
        align-items: center;
        overflow: hidden;
        padding: 20px 28px;
    }

    .receivable-stat-card .static-top-widget {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .receivable-stat-card .align-self-center {
        width: 42px;
        min-width: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .receivable-stat-card .align-self-center svg {
        width: 30px;
        height: 30px;
    }

    .receivable-stat-card .media-body {
        min-width: 0;
        position: relative;
        z-index: 1;
    }

    .receivable-stat-label {
        display: block;
        max-width: 170px;
        font-size: 14px;
        line-height: 1.25;
        font-weight: 700;
        white-space: normal;
    }

    .receivable-stat-value {
        display: block;
        margin-top: 4px;
        font-size: 28px;
        line-height: 1.1;
        font-weight: 800;
        letter-spacing: 0;
        white-space: nowrap;
    }

    .receivable-stat-card .icon-bg {
        opacity: .18;
        transform: scale(.9);
    }

    .dt-ext .dataTables_scrollBody {
        border-bottom: 1px solid #e6edef;
        overflow-x: auto !important;
    }

    .dt-ext table {
        width: 100% !important;
    }

    .dt-ext th,
    .dt-ext td {
        vertical-align: middle;
        white-space: nowrap;
        border-right: 1px solid #e6edef;
    }

    .dt-ext th:first-child,
    .dt-ext td:first-child {
        border-left: 1px solid #e6edef;
    }

    .dt-ext thead th {
        border-top: 1px solid #e6edef;
        border-bottom: 2px solid #e6edef !important;
        background: #fff;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.debts') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('app.debts') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row receivable-stat-grid">
        <div class="col-md-4">
            <div class="card o-hidden border-0">
                <div class="bg-primary b-r-4 card-body receivable-stat-card">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="file-text"></i></div>
                        <div class="media-body">
                            <span class="m-0 receivable-stat-label">{{ __('app.price_total') }}</span>
                            <h4 class="mb-0 num-ltr receivable-stat-value" title="{{ number_format($totalPrice, 2, ',', ' ') }}">
                                {{ $totalPriceShort }}
                            </h4>
                            <i class="icon-bg" data-feather="file-text"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card o-hidden border-0">
                <div class="bg-secondary b-r-4 card-body receivable-stat-card">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="check-circle"></i></div>
                        <div class="media-body">
                            <span class="m-0 receivable-stat-label">{{ __('app.price_paid') }}</span>
                            <h4 class="mb-0 num-ltr receivable-stat-value" title="{{ number_format($totalPaid, 2, ',', ' ') }}">
                                {{ $totalPaidShort }}
                            </h4>
                            <i class="icon-bg" data-feather="check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card o-hidden border-0">
                <div class="bg-danger b-r-4 card-body receivable-stat-card">
                    <div class="media static-top-widget">
                        <div class="align-self-center text-center"><i data-feather="alert-circle"></i></div>
                        <div class="media-body">
                            <span class="m-0 receivable-stat-label">{{ __('app.price_rest') }}</span>
                            <h4 class="mb-0 num-ltr receivable-stat-value" title="{{ number_format($totalRest, 2, ',', ' ') }}">
                                {{ $totalRestShort }}
                            </h4>
                            <i class="icon-bg" data-feather="alert-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.debts_list') }}</h5>
                </div>
                <div class="card-body">
                    <div class="dt-ext table-responsive">
                        <table class="display table table-striped table-hover nowrap" id="debts-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.date_sortee_stock') }}</th>
                                    <th>{{ __('app.product') }}</th>
                                    <th>{{ __('app.customer') }}</th>
                                    <th>{{ __('app.block_number') }}</th>
                                    <th>{{ __('app.bon_sortie') }}</th>
                                    <th>{{ __('app.bon_commande') }}</th>
                                    <th>{{ __('app.price_total') }}</th>
                                    <th>{{ __('app.price_paid') }}</th>
                                    <th>{{ __('app.price_rest') }}</th>
                                    <th>{{ __('app.reason') }}</th>
                                    <th>{{ __('app.user') }}</th>
                                    <th>{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($debts as $debt)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td data-order="{{ optional($debt->date_sortee_stock)->timestamp ?? $debt->created_at->timestamp }}">
                                        {{ optional($debt->date_sortee_stock)->format('d/m/Y') ?? $debt->created_at->format('d/m/Y') }}
                                    </td>
                                    <td>{{ $debt->product->name ?? '—' }}</td>
                                    <td>{{ $debt->customer_name ?? '—' }}</td>
                                    <td>{{ $debt->block_number ?? '—' }}</td>
                                    <td>{{ $debt->delivery_note_number ?? '—' }}</td>
                                    <td>{{ $debt->order_note_number ?? '—' }}</td>
                                    <td><span class="num-ltr">{{ number_format($debt->price_total ?? 0, 2, ',', ' ') }}</span></td>
                                    <td><span class="num-ltr">{{ number_format($debt->price_paid ?? 0, 2, ',', ' ') }}</span></td>
                                    <td>
                                        <span class="badge badge-light-danger">
                                            <span class="num-ltr">{{ number_format($debt->price_rest ?? 0, 2, ',', ' ') }}</span>
                                        </span>
                                    </td>
                                    <td>{{ $debt->reason ?? '—' }}</td>
                                    <td>{{ $debt->user->name ?? '—' }}</td>
                                    <td>
                                        @role('Admin')
                                        <a href="{{ route('stock.edit', $debt) }}" class="btn btn-sm btn-primary">
                                            <i data-feather="edit-2"></i>
                                        </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endrole
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="13" class="text-center text-muted">{{ __('app.no_debts') }}</td>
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
<script src="{{ asset('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/jszip.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/buttons.html5.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/buttons.print.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        const debtsTable = $('#debts-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            scrollX: true,
            autoWidth: false,
            order: [[1, 'desc']],
            columnDefs: [
                { orderable: false, targets: 12 }
            ]
        });
        setTimeout(function () {
            debtsTable.columns.adjust();
        }, 0);
    });
</script>
@endpush
