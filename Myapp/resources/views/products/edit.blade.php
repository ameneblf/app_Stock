@extends('layouts.default-layout.master')

@section('title', __('app.edit_product'))

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.edit_product') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">{{ __('app.products') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('app.edit') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.edit') }}: {{ $product->name }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.reference') }} <span class="text-danger">*</span></label>
                                <input type="text" name="reference"
                                       class="form-control @error('reference') is-invalid @enderror"
                                       value="{{ old('reference', $product->reference) }}">
                                @error('reference')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.name') }} <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $product->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.category') }} <span class="text-danger">*</span></label>
                                <select name="category_id"
                                        class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">{{ __('app.select_type') }}</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.status') }} <span class="text-danger">*</span></label>
                                <select name="status"
                                        class="form-select @error('status') is-invalid @enderror">
                                    <option value="active"   {{ old('status', $product->status) == 1 ? 'selected' : '' }}>{{ __('app.active') }}</option>
                                    <option value="inactive" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>{{ __('app.inactive') }}</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.quantity') }} <span class="text-danger">*</span></label>
                                <input type="text" name="quantity" inputmode="decimal"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       value="{{ old('quantity', $product->quantity) }}">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.minimum_quantity') }} <span class="text-danger">*</span></label>
                                <input type="text" name="minimum_quantity" inputmode="decimal"
                                       class="form-control @error('minimum_quantity') is-invalid @enderror"
                                       value="{{ old('minimum_quantity', $product->minimum_quantity) }}">
                                @error('minimum_quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.block_number') }}</label>
                                <input type="text" name="block_number"
                                       class="form-control @error('block_number') is-invalid @enderror"
                                       value="{{ old('block_number', $product->block_number) }}">
                                @error('block_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.thickness') }}</label>
                                <input type="text" inputmode="decimal" name="thickness"
                                       class="form-control @error('thickness') is-invalid @enderror"
                                       value="{{ old('thickness', $product->thickness) }}" placeholder="2">
                                <small class="text-muted">{{ __('app.thickness_default_hint') }}</small>
                                @error('thickness')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.length') }}</label>
                                <input type="text" inputmode="decimal" name="length"
                                       class="form-control @error('length') is-invalid @enderror"
                                       value="{{ old('length', $product->length) }}">
                                @error('length')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.width') }}</label>
                                <input type="text" inputmode="decimal" name="width"
                                       class="form-control @error('width') is-invalid @enderror"
                                       value="{{ old('width', $product->width) }}">
                                @error('width')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.location') }}</label>
                                <input type="text" name="location"
                                       class="form-control @error('location') is-invalid @enderror"
                                       value="{{ old('location', $product->location) }}">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.image') }}</label>
                                @if($product->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             width="80" height="80"
                                             style="object-fit:cover;border-radius:4px;">
                                    </div>
                                @endif
                                <input type="file" name="image" accept="image/*"
                                       class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">{{ __('app.description') }}</label>
                                <textarea name="description" rows="3"
                                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">{{ __('app.update') }}</button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
