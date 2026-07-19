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

    .table-filters {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 14px 16px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: flex-end;
    }
    .table-filters .filter-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 160px;
    }
    .table-filters label {
        font-size: 11px;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin: 0;
    }
    .table-filters select,
    .table-filters input {
        height: 34px;
        font-size: 13px;
        padding: 0 8px;
        border: 1px solid #ced4da;
        border-radius: 4px;
    }
    .table-filters .btn-reset {
        height: 34px;
        padding: 0 14px;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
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
                    <div class="table-filters mb-3">
                        <div class="filter-group">
                            <label for="filter-debt-product">{{ __('app.product') }}</label>
                            <select id="filter-debt-product">
                                <option value="">{{ __('app.all_products') }}</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->name }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="filter-debt-customer">{{ __('app.customer') }}</label>
                            <select id="filter-debt-customer">
                                <option value="">{{ __('app.all_customers') }}</option>
                                @foreach($debts->pluck('customer_name')->filter()->unique()->sort() as $customerName)
                                    <option value="{{ $customerName }}">{{ $customerName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="filter-debt-user">{{ __('app.user') }}</label>
                            <select id="filter-debt-user">
                                <option value="">{{ __('app.all_users') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->name }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="filter-debt-date-from">{{ __('app.from') }}</label>
                            <input type="date" id="filter-debt-date-from">
                        </div>
                        <div class="filter-group">
                            <label for="filter-debt-date-to">{{ __('app.to') }}</label>
                            <input type="date" id="filter-debt-date-to">
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-reset" id="reset-debts-filters">
                            <i data-feather="x-circle"></i> {{ __('app.reset') }}
                        </button>
                    </div>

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
        $.fn.dataTable.ext.search.push(function(settings, data) {
            if (settings.nTable.id !== 'debts-table') {
                return true;
            }

            const from = $('#filter-debt-date-from').val();
            const to = $('#filter-debt-date-to').val();

            if (!from && !to) {
                return true;
            }

            const parts = (data[1] || '').split('/');
            if (parts.length !== 3) {
                return true;
            }

            const rowDate = new Date(parts[2], parts[1] - 1, parts[0]);
            const fromDate = from ? new Date(from) : null;
            const toDate = to ? new Date(to) : null;

            return (!fromDate || rowDate >= fromDate) && (!toDate || rowDate <= toDate);
        });

        const debtsTable = $('#debts-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, '{{ __('app.all') }}']],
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

        const exactColumnSearch = (column, value) => {
            debtsTable
                .column(column)
                .search(value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '', true, false)
                .draw();
        };

        $('#filter-debt-product').on('change', function () {
            exactColumnSearch(2, this.value);
        });
        $('#filter-debt-customer').on('change', function () {
            exactColumnSearch(3, this.value);
        });
        $('#filter-debt-user').on('change', function () {
            exactColumnSearch(11, this.value);
        });
        $('#filter-debt-date-from, #filter-debt-date-to').on('change', function () {
            debtsTable.draw();
        });
        $('#reset-debts-filters').on('click', function () {
            $('#filter-debt-product, #filter-debt-customer, #filter-debt-user').val('');
            $('#filter-debt-date-from, #filter-debt-date-to').val('');
            debtsTable.search('').columns().search('').draw();
        });
    });
</script>
@endpush
