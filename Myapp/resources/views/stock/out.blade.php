@extends('layouts.default-layout.master')

@section('title', __('app.stock_out'))

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.stock_out') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('app.stock_out') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.remove_stock') }}</h5>
                </div>
                <div class="card-body">

                    <form action="{{ route('stock.out.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">{{ __('app.product') }} <span class="text-danger">*</span></label>
                            <select name="product_id"
                                    class="form-select @error('product_id') is-invalid @enderror">
                                <option value="">{{ __('app.select_product') }}</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ $product->reference }}) — {{ __('app.stock') }}: {{ $product->quantity }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('app.quantity') }} <span class="text-danger">*</span></label>
                            <input type="text" name="quantity" inputmode="decimal"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity') }}">
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('app.block_number') }}</label>
                            <input type="text" name="block_number"
                                   class="form-control @error('block_number') is-invalid @enderror"
                                   value="{{ old('block_number') }}">
                            @error('block_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('app.customer') }}</label>
                            <input type="text" name="customer_name"
                                   class="form-control @error('customer_name') is-invalid @enderror"
                                   value="{{ old('customer_name') }}">
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('app.date_sortee_stock') }} <span class="text-danger">*</span></label>
                            <input type="date" name="date_sortee_stock"
                                   class="form-control @error('date_sortee_stock') is-invalid @enderror"
                                   value="{{ old('date_sortee_stock', now()->format('Y-m-d')) }}"
                                   required>
                            @error('date_sortee_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ __('app.price_total') }}</label>
                                <input type="text" name="price_total" inputmode="decimal"
                                       class="form-control price-input @error('price_total') is-invalid @enderror"
                                       value="{{ old('price_total') }}">
                                @error('price_total')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ __('app.price_paid') }}</label>
                                <input type="text" name="price_paid" inputmode="decimal"
                                       class="form-control price-input @error('price_paid') is-invalid @enderror"
                                       value="{{ old('price_paid') }}">
                                @error('price_paid')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ __('app.price_rest') }}</label>
                                <input type="text" id="price-rest-preview" class="form-control" readonly>
                            </div>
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
                            <label class="form-label">{{ __('app.reason') }}</label>
                            <input type="text" name="reason"
                                   class="form-control @error('reason') is-invalid @enderror"
                                   value="{{ old('reason') }}"
                                   placeholder="{{ __('app.reason_placeholder') }}">
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-danger">
                            <i class="fa fa-arrow-up"></i> {{ __('app.remove_stock') }}
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function parseDecimal(value) {
        if (!value) {
            return 0;
        }

        value = value.toString().trim().replace(/\s/g, '');
        if (value.includes(',') && value.includes('.')) {
            value = value.replace(/\./g, '');
        }

        return parseFloat(value.replace(',', '.')) || 0;
    }

    function updatePriceRest() {
        const total = parseDecimal(document.querySelector('[name="price_total"]').value);
        const paid = parseDecimal(document.querySelector('[name="price_paid"]').value);
        document.getElementById('price-rest-preview').value = (total - paid).toFixed(2);
    }

    document.querySelectorAll('.price-input').forEach((input) => {
        input.addEventListener('input', updatePriceRest);
    });

    updatePriceRest();
</script>
@endpush
