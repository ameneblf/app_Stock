@extends('layouts.default-layout.master')

@section('title', __('app.history'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatable-extension.css') }}">
<style>
    /* ── Tabs ── */
    .nav-tabs.border-tab .nav-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .nav-tabs.border-tab .nav-link svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* ── Filters bar ── */
    .history-filters {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 14px 16px;
        margin-bottom: 16px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: flex-end;
    }
    .history-filters .filter-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 150px;
    }
    .history-filters .filter-group label {
        font-size: 11px;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin: 0;
    }
    .history-filters .filter-group select,
    .history-filters .filter-group input {
        font-size: 13px;
        height: 34px;
        padding: 0 8px;
        border: 1px solid #ced4da;
        border-radius: 4px;
    }
    .history-filters .btn-reset {
        height: 34px;
        padding: 0 14px;
        font-size: 13px;
        align-self: flex-end;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* ── Table ── */
    .dt-ext table { width: 100% !important; }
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
    .dt-ext .dataTables_scrollBody {
        border-bottom: 1px solid #e6edef;
        overflow-x: auto !important;
    }

    .history-export-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }
    .history-export-actions .btn {
        border-radius: 4px;
        padding: 6px 14px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.history') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ __('app.history') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-0">
                    <ul class="nav nav-tabs border-tab nav-primary" id="history-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-out-tab"
                               data-bs-toggle="tab" href="#tab-out" role="tab">
                                <i data-feather="arrow-up-circle"></i>
                                {{ __('app.stock_out') }}
                                <span class="badge badge-light-danger ms-1">{{ $movementsOut->count() }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-in-tab"
                               data-bs-toggle="tab" href="#tab-in" role="tab">
                                <i data-feather="arrow-down-circle"></i>
                                {{ __('app.stock_in') }}
                                <span class="badge badge-light-success ms-1">{{ $movementsIn->count() }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="history-tabContent">

                        {{-- ══════════════════ TAB IN ══════════════════ --}}
                        <div class="tab-pane fade" id="tab-in" role="tabpanel">

                            {{-- Filters IN --}}
                            <div class="history-filters mt-3">
                                <div class="filter-group">
                                    <label>{{ __('app.product') }}</label>
                                    <select id="filter-in-product">
                                        <option value="">— {{ __('app.all') }} —</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->name }}">{{ $p->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label>{{ __('app.user') }}</label>
                                    <select id="filter-in-user">
                                        <option value="">— {{ __('app.all') }} —</option>
                                        @foreach($users as $u)
                                            <option value="{{ $u->name }}">{{ $u->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label>{{ __('app.date_entre_stock') }} — {{ __('app.date_from') }}</label>
                                    <input type="date" id="filter-in-date-from">
                                </div>
                                <div class="filter-group">
                                    <label>{{ __('app.date_entre_stock') }} — {{ __('app.date_to') }}</label>
                                    <input type="date" id="filter-in-date-to">
                                </div>
                                <button class="btn btn-outline-secondary btn-reset" id="reset-in">
                                    <i data-feather="x-circle"></i> {{ __('app.reset') }}
                                </button>
                            </div>

                            <div class="dt-ext table-responsive">
                                <table class="display table table-striped table-hover nowrap" id="table-in">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('app.reference') }}</th>
                                            <th>{{ __('app.product') }}</th>
                                            <th>{{ __('app.quantity') }}</th>
                                            <th>{{ __('app.date_entre_stock') }}</th>
                                            <th>{{ __('app.bon_entree') }}</th>
                                            <th class="no-export">{{ __('app.image') }}</th>
                                            <th>{{ __('app.user') }}</th>
                                            <th>{{ __('app.reason') }}</th>
                                            <th>{{ __('app.date') }}</th>
                                            @role('Admin')
                                                <th class="no-export">{{ __('app.actions') }}</th>
                                            @endrole
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($movementsIn as $movement)
                                        <tr>
                                            <td></td>
                                            <td>{{ $movement->id }}</td>
                                            <td>{{ $movement->product->name ?? '—' }}</td>
                                            <td>
                                                <span class="num-ltr">{{ $movement->quantity }}</span>
                                                @if($movement->out_length && $movement->out_width && $movement->piece_count)
                                                    <small class="d-block text-muted num-ltr">
                                                        {{ $movement->out_length }} × {{ $movement->out_width }} × {{ $movement->piece_count }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td data-order="{{ optional($movement->date_entre_stock)->timestamp ?? 0 }}">
                                                {{ optional($movement->date_entre_stock)->format('d/m/Y') ?? '—' }}
                                            </td>
                                            <td>{{ $movement->bon_number ?? '—' }}</td>
                                            <td>
                                                @if($movement->image_bon_entree)
                                                    <a href="{{ asset('storage/'.$movement->image_bon_entree) }}" target="_blank">
                                                        <img src="{{ asset('storage/'.$movement->image_bon_entree) }}"
                                                             width="40" height="40"
                                                             style="object-fit:cover;border-radius:4px;">
                                                    </a>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>{{ $movement->user->name ?? '—' }}</td>
                                            <td>{{ $movement->reason ?? '—' }}</td>
                                            <td data-order="{{ $movement->created_at->timestamp }}">
                                                {{ $movement->created_at->format('d/m/Y H:i') }}
                                            </td>
                                            @role('Admin')
                                            <td>
                                                <a href="{{ route('stock.edit', $movement->id) }}"
                                                   class="btn btn-sm btn-primary">
                                                    <i data-feather="edit-2"></i>
                                                </a>
                                                <form id="delete-form-in-{{ $movement->id }}"
                                                      action="{{ route('stock.destroy', $movement->id) }}"
                                                      method="POST" style="display:inline;">
                                                    @csrf @method('DELETE')
                                                </form>
                                                <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="confirmDelete('in', {{ $movement->id }})">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                            </td>
                                            @endrole
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="{{ auth()->user() && auth()->user()->hasRole('Admin') ? 11 : 10 }}" class="text-center text-muted">
                                                {{ __('app.no_movements') }}
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- ══════════════════ TAB OUT ══════════════════ --}}
                        <div class="tab-pane fade show active" id="tab-out" role="tabpanel">

                            {{-- Filters OUT --}}
                            <div class="history-filters mt-3">
                                <div class="filter-group">
                                    <label>{{ __('app.product') }}</label>
                                    <select id="filter-out-product">
                                        <option value="">— {{ __('app.all') }} —</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->name }}">{{ $p->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label>{{ __('app.user') }}</label>
                                    <select id="filter-out-user">
                                        <option value="">— {{ __('app.all') }} —</option>
                                        @foreach($users as $u)
                                            <option value="{{ $u->name }}">{{ $u->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label>{{ __('app.date_sortee_stock') }} — {{ __('app.date_from') }}</label>
                                    <input type="date" id="filter-out-date-from">
                                </div>
                                <div class="filter-group">
                                    <label>{{ __('app.date_sortee_stock') }} — {{ __('app.date_to') }}</label>
                                    <input type="date" id="filter-out-date-to">
                                </div>
                                <button class="btn btn-outline-secondary btn-reset" id="reset-out">
                                    <i data-feather="x-circle"></i> {{ __('app.reset') }}
                                </button>
                            </div>

                            <div class="dt-ext table-responsive">
                                <table class="display table table-striped table-hover nowrap" id="table-out">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('app.date_sortee_stock') }}</th>
                                            <th>{{ __('app.chambre') }}</th>
                                            <th>{{ __('app.quantity') }}</th>
                                            <th>{{ __('app.reason') }}</th>
                                            <th>{{ __('app.block_number') }}</th>
                                            <th>{{ __('app.bon_commande') }}</th>
                                            <th>{{ __('app.bon_sortie') }}</th>
                                            <th>{{ __('app.price_total') }}</th>
                                            <th>{{ __('app.customer') }}</th>
                                            <th>{{ __('app.price_paid') }}</th>
                                            <th>{{ __('app.price_rest') }}</th>
                                            <th>{{ __('app.user') }}</th>
                                            <th class="no-export">{{ __('app.image') }}</th>
                                            <th>{{ __('app.date') }}</th>
                                            @role('Admin')
                                                <th class="no-export">{{ __('app.actions') }}</th>
                                            @endrole
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($movementsOut as $movement)
                                        <tr>
                                            <td></td>
                                            <td data-order="{{ optional($movement->date_sortee_stock)->timestamp ?? 0 }}">
                                                {{ optional($movement->date_sortee_stock)->format('d/m/Y') ?? '—' }}
                                            </td>
                                            <td>{{ $movement->product->name ?? '—' }}</td>
                                            <td>
                                                <span class="num-ltr">{{ $movement->quantity }}</span>
                                                @if($movement->out_length && $movement->out_width && $movement->piece_count)
                                                    <small class="d-block text-muted num-ltr">
                                                        {{ $movement->out_length }} × {{ $movement->out_width }} × {{ $movement->piece_count }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>{{ $movement->reason ?? '—' }}</td>
                                            <td>{{ $movement->block_number ?? '—' }}</td>
                                            <td>{{ $movement->order_note_number ?? '—' }}</td>
                                            <td>{{ $movement->delivery_note_number ?? '—' }}</td>
                                            <td>
                                                @if($movement->price_total !== null)
                                                    <span class="num-ltr">{{ $movement->price_total }}</span>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>{{ $movement->customer_name ?? '—' }}</td>
                                            <td>
                                                @if($movement->price_paid !== null)
                                                    <span class="num-ltr">{{ $movement->price_paid }}</span>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>
                                                @if($movement->price_rest !== null)
                                                    <span class="num-ltr">{{ $movement->price_rest }}</span>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>{{ $movement->user->name ?? '—' }}</td>
                                            <td>
                                                @if($movement->image_bon_sortie)
                                                    <a href="{{ asset('storage/'.$movement->image_bon_sortie) }}" target="_blank">
                                                        <img src="{{ asset('storage/'.$movement->image_bon_sortie) }}"
                                                             width="40" height="40"
                                                             style="object-fit:cover;border-radius:4px;">
                                                    </a>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td data-order="{{ $movement->created_at->timestamp }}">
                                                {{ $movement->created_at->format('d/m/Y H:i') }}
                                            </td>
                                            @role('Admin')
                                            <td>
                                                <a href="{{ route('stock.edit', $movement->id) }}"
                                                   class="btn btn-sm btn-primary">
                                                    <i data-feather="edit-2"></i>
                                                </a>
                                                <form id="delete-form-out-{{ $movement->id }}"
                                                      action="{{ route('stock.destroy', $movement->id) }}"
                                                      method="POST" style="display:inline;">
                                                    @csrf @method('DELETE')
                                                </form>
                                                <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="confirmDelete('out', {{ $movement->id }})">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                            </td>
                                            @endrole
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="{{ auth()->user() && auth()->user()->hasRole('Admin') ? 16 : 15 }}" class="text-center text-muted">
                                                {{ __('app.no_movements') }}
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>{{-- end tab-content --}}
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
<script src="{{ asset('assets/js/datatable/datatable-extension/pdfmake.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/vfs_fonts.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/buttons.html5.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/buttons.print.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>

<script>
$(document).ready(function () {

    // ─── Custom date range filter ─────────────────────────────────────────────
    // يشتغل على date_entre_stock لـ IN و date_sortee_stock لـ OUT
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        const tableId = settings.nTable.id;

        let dateFrom, dateTo;

        if (tableId === 'table-in') {
            dateFrom = $('#filter-in-date-from').val();
            dateTo   = $('#filter-in-date-to').val();
        } else if (tableId === 'table-out') {
            dateFrom = $('#filter-out-date-from').val();
            dateTo   = $('#filter-out-date-to').val();
        } else {
            return true;
        }

        if (!dateFrom && !dateTo) return true;

        const dateColumnIndex = tableId === 'table-in' ? 4 : 1;
        const cell  = settings.aoData[dataIndex].anCells?.[dateColumnIndex];
        const rowTs = cell ? parseInt(cell.getAttribute('data-order') || 0) : 0;

        // سجل بدون تاريخ — ما يظهرش عند الفلترة
        if (rowTs === 0) return false;

        const from = dateFrom ? new Date(dateFrom).getTime() / 1000 : null;
        const to   = dateTo   ? (new Date(dateTo).getTime() / 1000) + 86399 : null;

        if (from && rowTs < from) return false;
        if (to   && rowTs > to)   return false;
        return true;
    });

    // ─── Export buttons factory ───────────────────────────────────────────────
    const exportFormatter = {
        body: function (data) {
            return $('<div>').html(data).text().replace(/\s+/g, ' ').trim();
        }
    };

    function makeButtons(filename, title) {
        return [
            {
                extend: 'copy', text: '{{ __('app.copy') }}',
                exportOptions: { columns: ':visible:not(.no-export)', format: exportFormatter }
            },
            {
                extend: 'csv', text: 'CSV', filename: filename,
                exportOptions: { columns: ':visible:not(.no-export)', format: exportFormatter }
            },
            {
                extend: 'excel', text: 'Excel', filename: filename, title: title,
                exportOptions: { columns: ':visible:not(.no-export)', format: exportFormatter }
            },
            {
                extend: 'pdfHtml5', text: 'PDF', filename: filename, title: title,
                orientation: 'landscape', pageSize: 'A4',
                exportOptions: { columns: ':visible:not(.no-export)', format: exportFormatter },
                customize: function (doc) {
                    doc.defaultStyle.fontSize = 8;
                    doc.styles.tableHeader.fontSize = 8;
                    doc.styles.title.fontSize = 14;
                    doc.pageMargins = [18, 28, 18, 28];
                    if (doc.content[1]?.table) {
                        doc.content[1].layout = 'lightHorizontalLines';
                        doc.content[1].table.widths =
                            Array(doc.content[1].table.body[0].length).fill('*');
                    }
                }
            },
            {
                extend: 'print', text: '{{ __('app.print') }}', title: title,
                exportOptions: { columns: ':visible:not(.no-export)', format: exportFormatter }
            }
        ];
    }

    // ─── drawCallback مشترك ───────────────────────────────────────────────────
    function drawCallback() {
        const pageInfo = this.api().page.info();
        this.api().column(0, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = pageInfo.start + i + 1;
        });
        if (typeof feather !== 'undefined') feather.replace();
    }

    // ─── DataTable OUT ────────────────────────────────────────────────────────
    const dtOut = $('#table-out').DataTable({
        dom: "<'history-export-actions'B><'row'<'col-sm-6'l><'col-sm-6'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        buttons: makeButtons('Stock_OUT', '{{ __('app.stock_out') }}'),
        scrollX: true,
        autoWidth: false,
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, '{{ __('app.view_all') }}']],
        order: [[1, 'desc']],
        columnDefs: [
            { orderable: false, searchable: false, targets: [0, 13] },
            @role('Admin')
            { orderable: false, searchable: false, targets: [15] },
            @endrole
        ],
        drawCallback: drawCallback
    });
    setTimeout(function () {
        dtOut.columns.adjust();
    }, 0);

    // فلاتر OUT
    $('#filter-out-product').on('change', function () {
        dtOut.column(2).search(this.value).draw();
    });
    $('#filter-out-user').on('change', function () {
        dtOut.column(12).search(this.value).draw();
    });
    $('#filter-out-date-from, #filter-out-date-to').on('change', function () {
        dtOut.draw();
    });
    $('#reset-out').on('click', function () {
        $('#filter-out-product, #filter-out-user').val('');
        $('#filter-out-date-from, #filter-out-date-to').val('');
        dtOut.search('').columns().search('').draw();
    });

    // ─── DataTable IN — lazy init ─────────────────────────────────────────────
    let dtIn = null;

    $('#tab-in-tab').on('shown.bs.tab', function () {
        if (dtIn) return;

        dtIn = $('#table-in').DataTable({
            dom: "<'history-export-actions'B><'row'<'col-sm-6'l><'col-sm-6'f>>" +
                 "<'row'<'col-sm-12'tr>>" +
                 "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            buttons: makeButtons('Stock_IN', '{{ __('app.stock_in') }}'),
            scrollX: true,
            autoWidth: false,
            pageLength: 15,
            lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, '{{ __('app.view_all') }}']],
            order: [[9, 'desc']],
            columnDefs: [
                { orderable: false, searchable: false, targets: [0, 6] },
                @role('Admin')
                { orderable: false, searchable: false, targets: [10] },
                @endrole
            ],
            drawCallback: drawCallback
        });

        dtIn.columns.adjust();

        // فلاتر IN
        $('#filter-in-product').on('change', function () {
            dtIn.column(2).search(this.value).draw();
        });
        $('#filter-in-user').on('change', function () {
            dtIn.column(7).search(this.value).draw();
        });
        $('#filter-in-date-from, #filter-in-date-to').on('change', function () {
            dtIn.draw();
        });
        $('#reset-in').on('click', function () {
            $('#filter-in-product, #filter-in-user').val('');
            $('#filter-in-date-from, #filter-in-date-to').val('');
            dtIn.search('').columns().search('').draw();
        });
    });

    $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
        dtOut.columns.adjust();
        if (dtIn) dtIn.columns.adjust();
    });

});

// ─── Confirm Delete ───────────────────────────────────────────────────────────
function confirmDelete(prefix, id) {
    swal({
        title: '{{ __('app.confirm_delete_title') }}',
        text: '{{ __('app.confirm_delete_text') }}',
        icon: 'warning',
        buttons: {
            cancel: '{{ __('app.cancel') }}',
            confirm: '{{ __('app.yes_delete') }}'
        },
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            document.getElementById('delete-form-' + prefix + '-' + id).submit();
        }
    });
}
</script>
@endpush
