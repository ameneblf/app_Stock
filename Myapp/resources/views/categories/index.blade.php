@extends('layouts.default-layout.master')

@section('title', __('app.categories'))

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
    .table-filters select {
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
                <h3>{{ __('app.categories') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('app.categories') }}</li>
                </ol>
            </div>
            <div class="col-sm-6 text-end">
                <a href="{{ route('categories.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> {{ __('app.add_category') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.all_categories') }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-filters mb-3">
                        <div class="filter-group">
                            <label for="filter-category-status">{{ __('app.status') }}</label>
                            <select id="filter-category-status">
                                <option value="">{{ __('app.all_statuses') }}</option>
                                <option value="{{ __('app.active') }}">{{ __('app.active') }}</option>
                                <option value="{{ __('app.inactive') }}">{{ __('app.inactive') }}</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-reset" id="reset-categories-filters">
                            <i data-feather="x-circle"></i> {{ __('app.reset') }}
                        </button>
                    </div>

                    <div class="dt-ext table-responsive">
                        <table class="display" id="categories-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th>{{ __('app.description') }}</th>
                                    <th>{{ __('app.status') }}</th>
                                    <th>{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->description ?? '—' }}</td>
                                    <td data-search="{{ $category->status == 1 ? __('app.active') : __('app.inactive') }}">
                                        @if($category->status == 1)
                                            <span class="badge badge-light-success">{{ __('app.active') }}</span>
                                        @else
                                            <span class="badge badge-light-danger">{{ __('app.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('categories.edit', $category) }}"
                                           class="btn btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>

                                        <form id="delete-form-{{ $category->id }}"
                                              action="{{ route('categories.destroy', $category) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button type="button" class="btn btn-danger"
                                                onclick="confirmDelete({{ $category->id }})">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">{{ __('app.no_categories') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th>{{ __('app.description') }}</th>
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
<script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>
    <script>
    $(document).ready(function() {
        const categoriesTable = $('#categories-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, '{{ __('app.all') }}']],
            responsive: true,
            columnDefs: [
                { orderable: false, targets: 4 }
            ]
        });

        $('#filter-category-status').on('change', function () {
            const value = this.value;
            categoriesTable
                .column(3)
                .search(value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '', true, false)
                .draw();
        });

        $('#reset-categories-filters').on('click', function () {
            $('#filter-category-status').val('');
            categoriesTable.search('').columns().search('').draw();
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
