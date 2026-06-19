@extends('layouts.default-layout.master')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Dashboard</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-1">Total Products</p>
                            <h4 class="mb-0">{{ $totalProducts }}</h4>
                        </div>
                        <div class="avatar-sm bg-primary bg-soft rounded p-2">
                            <i data-feather="box" class="text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-1">Total Categories</p>
                            <h4 class="mb-0">{{ $totalCategories }}</h4>
                        </div>
                        <div class="avatar-sm bg-success bg-soft rounded p-2">
                            <i data-feather="tag" class="text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-1">Total Quantity</p>
                            <h4 class="mb-0">{{ $totalQuantity }}</h4>
                        </div>
                        <div class="avatar-sm bg-warning bg-soft rounded p-2">
                            <i data-feather="layers" class="text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-muted mb-1">Low Stock</p>
                            <h4 class="mb-0">{{ $lowStock }}</h4>
                        </div>
                        <div class="avatar-sm bg-danger bg-soft rounded p-2">
                            <i data-feather="alert-triangle" class="text-danger"></i>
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
                    <h5>Recent Stock Movements</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Product</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Before</th>
                                    <th>After</th>
                                    <th>User</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentMovements as $movement)
                                <tr>
                                    <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $movement->product->name ?? '—' }}</td>
                                    <td>
                                        @if($movement->type === 'IN')
                                            <span class="badge badge-light-success">IN</span>
                                        @elseif($movement->type === 'OUT')
                                            <span class="badge badge-light-danger">OUT</span>
                                        @else
                                            <span class="badge badge-light-warning">ADJUSTMENT</span>
                                        @endif
                                    </td>
                                    <td>{{ $movement->quantity }}</td>
                                    <td>{{ $movement->stock_before }}</td>
                                    <td>{{ $movement->stock_after }}</td>
                                    <td>{{ $movement->user->name ?? '—' }}</td>
                                    <td>{{ $movement->reason ?? '—' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No movements yet.</td>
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