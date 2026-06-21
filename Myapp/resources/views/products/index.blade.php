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

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="dt-ext table-responsive">
                        <table class="display" id="products-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.image') }}</th>
                                    <th>{{ __('app.reference') }}</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th>{{ __('app.category') }}</th>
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
                                    <td>{{ $product->reference }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->category->name ?? '—' }}</td>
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
                                        <a href="{{ route('products.edit', $product) }}"
                                           class="btn btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">{{ __('app.no_products') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.image') }}</th>
                                    <th>{{ __('app.reference') }}</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th>{{ __('app.category') }}</th>
                                    <th>{{ __('app.quantity') }}</th>
                                    <th>{{ __('app.minimum_quantity') }}</th>
                                    <th>{{ __('app.status') }}</th>
                                    <th>{{ __('app.actions') }}</th>
                                </tr>
                            </tfoot>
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
<script>
    $(document).ready(function() {
        $('#products-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [1, 8] }
            ]
        });
    });
</script>
@endpush