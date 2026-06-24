@extends('layouts.default-layout.master')

@section('title', __('app.history'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatable-extension.css') }}">
@endpush

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.history') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('app.history') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.all_movements') }}</h5>
                </div>
                <div class="card-body">
                    <div class="dt-ext table-responsive">
                        <table class="display" id="history-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.date') }}</th>
                                    <th>{{ __('app.product') }}</th>
                                    <th>{{ __('app.movement_type') }}</th>
                                    <th>{{ __('app.quantity') }}</th>
                                    <th>{{ __('app.before') }}</th>
                                    <th>{{ __('app.after') }}</th>
                                    <th>{{ __('app.date_entre_stock') }}</th>
                                    <th>{{ __('app.date_sortee_stock') }}</th>
                                    <th>{{ __('app.bon_number') }}</th>
                                    <th>{{ __('app.block_number') }}</th>
                                    <th>{{ __('app.price_total') }}</th>
                                    <th>{{ __('app.price_paid') }}</th>
                                    <th>{{ __('app.price_rest') }}</th>
                                    <th>{{ __('app.image') }}</th>
                                    <th>{{ __('app.user') }}</th>
                                    <th>{{ __('app.reason') }}</th>
                                    @role('Admin')
                                        <th>{{ __('app.actions') }}</th>
                                    @endrole
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($movements as $movement)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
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
                                    <td>{{ optional($movement->date_entre_stock)->format('d/m/Y') ?? '—' }}</td>
                                    <td>{{ optional($movement->date_sortee_stock)->format('d/m/Y') ?? '—' }}</td>
                                    <td>{{ $movement->bon_number ?? '—' }}</td>
                                    <td>{{ $movement->block_number ?? '—' }}</td>
                                    <td>{{ $movement->price_total ?? '—' }}</td>
                                    <td>{{ $movement->price_paid ?? '—' }}</td>
                                    <td>{{ $movement->price_rest ?? '—' }}</td>
                                    <td>
                                        @php
                                            $bonImage = $movement->type === 'IN' ? $movement->image_bon_entree : $movement->image_bon_sortie;
                                        @endphp
                                        @if($bonImage)
                                            <a href="{{ asset('storage/'.$bonImage) }}" target="_blank">
                                                <img src="{{ asset('storage/'.$bonImage) }}"
                                                     width="40" height="40"
                                                     style="object-fit:cover;border-radius:4px;">
                                            </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $movement->user->name ?? '—' }}</td>
                                    <td>{{ $movement->reason ?? '—' }}</td>
                                    @role('Admin')
                                    <td>
                                        <a href="{{ route('stock.edit', $movement->id) }}" class="btn btn-sm btn-primary">
                                            <i data-feather="edit-2"></i>
                                        </a>

                                        <form id="delete-form-{{ $movement->id }}"
                                            action="{{ route('stock.destroy', $movement->id) }}"
                                            method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button type="button" class="btn btn-sm btn-danger"
                                                onclick="confirmDelete({{ $movement->id }})">
                                            <i data-feather="trash-2"></i>
                                        </button>
                                    </td>
                                    @endrole
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ auth()->user() && auth()->user()->hasRole('Admin') ? 18 : 17 }}" class="text-center text-muted">{{ __('app.no_movements') }}</td>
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
<script src="{{ asset('assets/js/datatable/datatable-extension/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatable-extension/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#history-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            responsive: true,
            order: [[1, 'desc']],
            columnDefs: [
                { orderable: false, targets: 14 }
            ]
        });
    });
    function confirmDelete(id) {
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
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endpush
