@extends('layouts.default-layout.master')

@section('title', 'Stock Out')

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Stock Out</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Stock Out</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Remove Stock</h5>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('stock.out.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Product <span class="text-danger">*</span></label>
                            <select name="product_id"
                                    class="form-select @error('product_id') is-invalid @enderror">
                                <option value="">-- Select Product --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ $product->reference }}) — Stock: {{ $product->quantity }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('app.bon_sortie') }}</label>
                            <input type="text" name="bon_number"
                                class="form-control @error('bon_number') is-invalid @enderror"
                                value="{{ old('bon_number') }}">
                            @error('bon_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" min="1"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity') }}">
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('app.bon_sortie') }}</label>
                            <input type="text" name="bon_number"
                                class="form-control @error('bon_number') is-invalid @enderror"
                                value="{{ old('bon_number') }}">
                            @error('bon_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('app.image_bon_sortie') }}</label>
                            <input type="file" name="image_bon_sortie" accept="image/*"
                                class="form-control @error('image_bon_sortie') is-invalid @enderror">
                            @error('image_bon_sortie')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Reason</label>
                            <input type="text" name="reason"
                                   class="form-control @error('reason') is-invalid @enderror"
                                   value="{{ old('reason') }}" placeholder="Optional reason">
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-danger">
                            <i class="fa fa-arrow-up"></i> Remove Stock
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection