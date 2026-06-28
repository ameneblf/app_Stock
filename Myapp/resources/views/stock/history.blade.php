@extends('layouts.default-layout.master')

@section('title', __('app.history'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatable-extension.css') }}">
<style>
    .nav-tabs.border-tab.nav-primary .nav-link.active {
        border-bottom: 2px solid #5867dd;
        color: #5867dd;
    }
    .dt-ext table {
        width: 100% !important;
    }
    .dt-ext th, .dt-ext td {
        vertical-align: middle;
        white-space: nowrap;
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
                    {{-- Tabs --}}
                    <ul class="nav nav-tabs border-tab nav-primary" id="history-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-in-tab" data-bs-toggle="tab"
                               href="#tab-in" role="tab" aria-selected="true">
                                <i data-feather="arrow-down-circle"></i>
                                {{ __('app.stock_in') }}
                                <span class="badge badge-light-success ms-1">{{ $movementsIn->count() }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-out-tab" data-bs-toggle="tab"
                               href="#tab-out" role="tab" aria-selected="false">
                                <i data-feather="arrow-up-circle"></i>
                                {{ __('app.stock_out') }}
                                <span class="badge badge-light-danger ms-1">{{ $movementsOut->count() }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="history-tabContent">

                        {{-- ═══════════════ TAB IN ═══════════════ --}}
                        <div class="tab-pane fade show active" id="tab-in" role="tabpanel">
                            <div class="dt-ext table-responsive mt-3">
                                <table class="display table table-striped table-hover nowrap" id="table-in">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('app.reference') }}</th>
                                            <th>{{ __('app.product') }}</th>
                                            <th>{{ __('app.quantity') }}</th>
                                            <th>{{ __('app.before') }}</th>
                                            <th>{{ __('app.after') }}</th>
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
                                            <td>{{ $movement->quantity }}</td>
                                            <td>{{ $movement->stock_before }}</td>
                                            <td>{{ $movement->stock_after }}</td>
                                            <td>{{ optional($movement->date_entre_stock)->format('d/m/Y') ?? '—' }}</td>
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
                                            <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                            @role('Admin')
                                            <td>
                                                <a href="{{ route('stock.edit', $movement->id) }}"
                                                   class="btn btn-sm btn-primary">
                                                    <i data-feather="edit-2"></i>
                                                </a>
                                                <form id="delete-form-in-{{ $movement->id }}"
                                                      action="{{ route('stock.destroy', $movement->id) }}"
                                                      method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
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
                                            <td colspan="13" class="text-center text-muted">
                                                {{ __('app.no_movements') }}
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- ═══════════════ TAB OUT ═══════════════ --}}
                        <div class="tab-pane fade" id="tab-out" role="tabpanel">
                            <div class="dt-ext table-responsive mt-3">
                                <table class="display table table-striped table-hover nowrap" id="table-out">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('app.reference') }}</th>
                                            <th>{{ __('app.product') }}</th>
                                            <th>{{ __('app.quantity') }}</th>
                                            <th>{{ __('app.before') }}</th>
                                            <th>{{ __('app.after') }}</th>
                                            <th>{{ __('app.date_sortee_stock') }}</th>
                                            <th>{{ __('app.block_number') }}</th>
                                            <th>{{ __('app.bon_sortie') }}</th>
                                            <th>{{ __('app.price_total') }}</th>
                                            <th>{{ __('app.price_paid') }}</th>
                                            <th>{{ __('app.price_rest') }}</th>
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
                                        @forelse($movementsOut as $movement)
                                        <tr>
                                            <td></td>
                                            <td>{{ $movement->id }}</td>
                                            <td>{{ $movement->product->name ?? '—' }}</td>
                                            <td>{{ $movement->quantity }}</td>
                                            <td>{{ $movement->stock_before }}</td>
                                            <td>{{ $movement->stock_after }}</td>
                                            <td>{{ optional($movement->date_sortee_stock)->format('d/m/Y') ?? '—' }}</td>
                                            <td>{{ $movement->block_number ?? '—' }}</td>
                                            <td>{{ $movement->bon_number ?? '—' }}</td>
                                            <td>{{ $movement->price_total ?? '—' }}</td>
                                            <td>{{ $movement->price_paid ?? '—' }}</td>
                                            <td>{{ $movement->price_rest ?? '—' }}</td>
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
                                            <td>{{ $movement->user->name ?? '—' }}</td>
                                            <td>{{ $movement->reason ?? '—' }}</td>
                                            <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                            @role('Admin')
                                            <td>
                                                <a href="{{ route('stock.edit', $movement->id) }}"
                                                   class="btn btn-sm btn-primary">
                                                    <i data-feather="edit-2"></i>
                                                </a>
                                                <form id="delete-form-out-{{ $movement->id }}"
                                                      action="{{ route('stock.destroy', $movement->id) }}"
                                                      method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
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
                                            <td colspan="17" class="text-center text-muted">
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
<script src="{{ asset('assets/js/datatable/datatable-extension/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>

<script>
$(document).ready(function () {

    const exportFormatter = {
        body: function (data) {
            return $('<div>').html(data).text().replace(/\s+/g, ' ').trim();
        }
    };

    const dtConfig = (tableId, filename, title, adminTargets) => ({
        dom: "<'history-export-actions'B><'row'<'col-sm-6'l><'col-sm-6'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        buttons: [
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
                    if (doc.content[1] && doc.content[1].table) {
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
        ],
        responsive: true,
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, '{{ __('app.view_all') }}']],
        order: [[11, 'desc']],
        columnDefs: [
            { orderable: false, searchable: false, targets: [0, 8] },
            ...(adminTargets ? [{ orderable: false, searchable: false, targets: adminTargets }] : [])
        ],
        drawCallback: function () {
            const pageInfo = this.api().page.info();
            this.api().column(0, { page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = pageInfo.start + i + 1;
            });
        }
    });

    // ─── DataTable IN ─────────────────────────────────────────────────────────
    @role('Admin')
    const tableIn = $('#table-in').DataTable({
        ...dtConfig('Stock_IN', '{{ __('app.stock_in') }}', [12]),
    });
    @else
    const tableIn = $('#table-in').DataTable({
        ...dtConfig('Stock_IN', '{{ __('app.stock_in') }}', null),
        columnDefs: [{ orderable: false, searchable: false, targets: [0, 8] }]
    });
    @endrole

    // ─── DataTable OUT ────────────────────────────────────────────────────────
    // يتهيأ عند أول فتح للـ tab لتفادي مشكلة الـ width
    let tableOutInit = false;
    $('#tab-out-tab').on('shown.bs.tab', function () {
        if (!tableOutInit) {
            @role('Admin')
            $('#table-out').DataTable({
                ...dtConfig('Stock_OUT', '{{ __('app.stock_out') }}', [16]),
            });
            @else
            $('#table-out').DataTable({
                ...dtConfig('Stock_OUT', '{{ __('app.stock_out') }}', null),
                columnDefs: [{ orderable: false, searchable: false, targets: [0, 12] }]
            });
            @endrole
            tableOutInit = true;
        }
    });

    // ─── Feather Icons refresh بعد كل render ─────────────────────────────────
    $('#table-in, #table-out').on('draw.dt', function () {
        if (typeof feather !== 'undefined') feather.replace();
    });
});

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