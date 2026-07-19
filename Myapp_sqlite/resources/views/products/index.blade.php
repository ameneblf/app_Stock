@extends('layouts.default-layout.master')

@section('title', __('app.products'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatable-extension.css') }}">
<style>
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
                    <div class="table-filters mb-3">
                        <div class="filter-group">
                            <label for="filter-product-type">{{ __('app.category') }}</label>
                            <select id="filter-product-type">
                                <option value="">{{ __('app.all_types') }}</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->name }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="filter-product-texture">{{ __('app.texture') }}</label>
                            <select id="filter-product-texture">
                                <option value="">{{ __('app.all_textures') }}</option>
                                @foreach($textures as $texture)
                                    <option value="{{ $texture->name }}">{{ $texture->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="filter-product-status">{{ __('app.status') }}</label>
                            <select id="filter-product-status">
                                <option value="">{{ __('app.all_statuses') }}</option>
                                <option value="{{ __('app.active') }}">{{ __('app.active') }}</option>
                                <option value="{{ __('app.inactive') }}">{{ __('app.inactive') }}</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-reset" id="reset-products-filters">
                            <i data-feather="x-circle"></i> {{ __('app.reset') }}
                        </button>
                    </div>

                    <div class="dt-ext table-responsive">
                        <table class="display" id="products-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.image') }}</th>
                                    <th>{{ __('app.reference') }}</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th>{{ __('app.category') }}</th>
                                    <th>{{ __('app.texture') }}</th>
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
                                    <td>{{ $product->texture->name ?? '—' }}</td>
                                    <td>
                                        @if($product->quantity <= $product->minimum_quantity)
                                            <span class="badge badge-light-danger">{{ $product->quantity }}</span>
                                        @else
                                            <span class="badge badge-light-success">{{ $product->quantity }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->minimum_quantity }}</td>
                                    <td data-search="{{ $product->status == 1 ? __('app.active') : __('app.inactive') }}">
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
        const productsTable = $('#products-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, '{{ __('app.all') }}']],
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [1, 9] }
            ]
        });

        const exactColumnSearch = (column, value) => {
            productsTable
                .column(column)
                .search(value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '', true, false)
                .draw();
        };

        $('#filter-product-type').on('change', function () {
            exactColumnSearch(4, this.value);
        });
        $('#filter-product-texture').on('change', function () {
            exactColumnSearch(5, this.value);
        });
        $('#filter-product-status').on('change', function () {
            exactColumnSearch(8, this.value);
        });
        $('#reset-products-filters').on('click', function () {
            $('#filter-product-type, #filter-product-texture, #filter-product-status').val('');
            productsTable.search('').columns().search('').draw();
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
