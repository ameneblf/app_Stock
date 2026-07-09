@extends('layouts.default-layout.master')

@section('title', __('app.users'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datatable-extension.css') }}">
@endpush

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.users') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('app.users') }}</li>
                </ol>
            </div>
            <div class="col-sm-6 text-end">
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> {{ __('app.add_user') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.all_users') }}</h5>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="dt-ext table-responsive">
                        <table class="display" id="users-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th>{{ __('app.email') }}</th>
                                    <th>{{ __('app.role') }}</th>
                                    <th>{{ __('app.status') }}</th>
                                    <th>{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->roles->pluck('name')->join(', ') ?: '—' }}</td>
                                    <td>
                                        @if($user->status == 1)
                                            <span class="badge badge-light-success">{{ __('app.active') }}</span>
                                        @else
                                            <span class="badge badge-light-danger">{{ __('app.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('users.edit', $user) }}"
                                        class="btn btn-warning btn">
                                            <i class="fa fa-pencil"></i> 
                                        </a>
                                        @if(auth()->id() !== $user->id)
                                        <form id="delete-form-{{ $user->id }}"
                                            action="{{ route('users.destroy', $user) }}"
                                            method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button type="button" class="btn btn-danger btn-xs" onclick="confirmDelete({{ $user->id }})">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">{{ __('app.no_users') }}</td>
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
        $('#users-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            responsive: true,
            columnDefs: [
                { orderable: false, targets: 5 }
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