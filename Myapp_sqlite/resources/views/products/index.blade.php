@extends('layouts.default-layout.master')

@section('title', __('app.products'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatable-extension.css') }}">
@endpush

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.products') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('app.products') }}</li>
                </ol>
            </div>
            <div class="col-sm-6 text-end">
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> {{ __('app.add_product') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.all_products') }}</h5>
                </div>
                <div class="card-body">

                    <div class="dt-ext table-responsive">
                        <table class="display" id="products-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.image') }}</th>
                                    <th>{{ __('app.reference') }}</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th>{{ __('app.category') }}</th>
                                    <th>{{ __('app.color') }}</th>
                                    <th>{{ __('app.quantity') }}</th>
                                    <th>{{ __('app.minimum_quantity') }}</th>
                                    <th>{{ __('app.status') }}</th>
                                    <th>{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('storage/'.$product->image) }}"
                                                 width="50" height="50"
                                                 style="object-fit:cover;border-radius:4px;">
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->reference ?? '—' }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->category->name ?? '—' }}</td>
                                    <td>@include('products.partials.color-pill', ['color' => $product->color])</td>
                                    <td>
                                        @if($product->quantity <= $product->minimum_quantity)
                                            <span class="badge badge-light-danger">{{ $product->quantity }}</span>
                                        @else
                                            <span class="badge badge-light-success">{{ $product->quantity }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->minimum_quantity }}</td>
                                    <td>
                                        @if($product->status == 1)
                                            <span class="badge badge-light-success">{{ __('app.active') }}</span>
                                        @else
                                            <span class="badge badge-light-danger">{{ __('app.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('products.show', $product) }}"
                                           class="btn btn-info">
                                            <i class="fa fa-eye"></i>
                                        </a>

                                        <a href="{{ route('products.edit', $product) }}"
                                           class="btn btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        
                                        <form id="delete-form-{{ $product->id }}"
                                            action="{{ route('products.destroy', $product) }}"
                                            method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $product->id }})">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">{{ __('app.no_products') }}</td>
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
        $('#products-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [1, 9] }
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
