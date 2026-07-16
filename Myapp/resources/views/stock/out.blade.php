@extends('layouts.default-layout.master')

@section('title', __('app.stock_out'))

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/select2.css') }}">
<style>
    .select2-container {
        width: 100% !important;
    }

    .select2-container--default .select2-selection--single {
        min-height: 38px;
        border-color: #ced4da;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px;
    }
</style>
@endpush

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
                                    class="form-select stock-product-select @error('product_id') is-invalid @enderror"
                                    data-placeholder="{{ __('app.select_product') }}">
                                <option value="">{{ __('app.select_product') }}</option>
                                @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    data-length="{{ $product->length }}"
                                    data-width="{{ $product->width }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} ({{ $product->reference }}) — {{ __('app.stock') }}: {{ $product->quantity }}
                                </option>
                            @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ __('app.length') }} <span class="text-danger">*</span></label>
                                <input type="text" name="out_length" inputmode="decimal"
                                       class="form-control stock-calc-input @error('out_length') is-invalid @enderror"
                                       value="{{ old('out_length') }}">
                                @error('out_length')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ __('app.width') }} <span class="text-danger">*</span></label>
                                <input type="text" name="out_width" inputmode="decimal"
                                       class="form-control stock-calc-input @error('out_width') is-invalid @enderror"
                                       value="{{ old('out_width') }}">
                                @error('out_width')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ __('app.piece_count') }} <span class="text-danger">*</span></label>
                                <input type="text" name="piece_count" inputmode="decimal"
                                       class="form-control stock-calc-input @error('piece_count') is-invalid @enderror"
                                       value="{{ old('piece_count') }}">
                                @error('piece_count')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('app.final_quantity') }}</label>
                            <input type="text" id="final-quantity-preview" class="form-control" readonly>
                            <small class="text-muted">{{ __('app.final_quantity_hint') }}</small>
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

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.bon_sortie') }}</label>
                                <input type="text" name="delivery_note_number"
                                       class="form-control @error('delivery_note_number') is-invalid @enderror"
                                       value="{{ old('delivery_note_number') }}">
                                @error('delivery_note_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.bon_commande') }}</label>
                                <input type="text" name="order_note_number"
                                       class="form-control @error('order_note_number') is-invalid @enderror"
                                       value="{{ old('order_note_number') }}">
                                @error('order_note_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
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
<script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>
<script>
    $('.stock-product-select').select2({
        placeholder: $('.stock-product-select').data('placeholder'),
        allowClear: true,
        width: '100%'
    });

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

    function updateFinalQuantity() {
        const length = parseDecimal(document.querySelector('[name="out_length"]').value);
        const width = parseDecimal(document.querySelector('[name="out_width"]').value);
        const pieces = parseDecimal(document.querySelector('[name="piece_count"]').value);
        document.getElementById('final-quantity-preview').value = ((length / 100) * (width / 100) * pieces).toFixed(2);
    }

    function fillProductDimensions() {
        const selected = document.querySelector('[name="product_id"]').selectedOptions[0];
        if (!selected) {
            return;
        }

        const lengthInput = document.querySelector('[name="out_length"]');
        const widthInput = document.querySelector('[name="out_width"]');

        if (!lengthInput.value && selected.dataset.length) {
            lengthInput.value = selected.dataset.length;
        }

        if (!widthInput.value && selected.dataset.width) {
            widthInput.value = selected.dataset.width;
        }

        updateFinalQuantity();
    }

    document.querySelectorAll('.price-input').forEach((input) => {
        input.addEventListener('input', updatePriceRest);
    });

    document.querySelectorAll('.stock-calc-input').forEach((input) => {
        input.addEventListener('input', updateFinalQuantity);
    });

    $('[name="product_id"]').on('change', fillProductDimensions);

    fillProductDimensions();
    updatePriceRest();
    updateFinalQuantity();
</script>
@endpush
