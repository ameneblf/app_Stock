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
                                <label class="form-label">{{ __('app.name') }} <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $product->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.reference') }}</label>
                                <input type="text" name="reference"
                                       class="form-control @error('reference') is-invalid @enderror"
                                       value="{{ old('reference', $product->reference) }}">
                                @error('reference')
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
                                <label class="form-label">{{ __('app.texture') }}</label>
                                <select name="texture_id"
                                        class="form-select @error('texture_id') is-invalid @enderror">
                                    <option value="">{{ __('app.select_texture') }}</option>
                                    @foreach($textures as $texture)
                                        <option value="{{ $texture->id }}"
                                            {{ old('texture_id', $product->texture_id) == $texture->id ? 'selected' : '' }}>
                                            {{ $texture->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('texture_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.status') }} <span class="text-danger">*</span></label>
                                <select name="status"
                                        class="form-select @error('status') is-invalid @enderror">
                                    @php($currentStatus = old('status', $product->status ? 'active' : 'inactive'))
                                    <option value="active"   {{ $currentStatus == 'active'   ? 'selected' : '' }}>{{ __('app.active') }}</option>
                                    <option value="inactive" {{ $currentStatus == 'inactive' ? 'selected' : '' }}>{{ __('app.inactive') }}</option>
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
                                    <div class="mb-2 d-inline-flex flex-column gap-2">
                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             width="80" height="80"
                                             style="object-fit:cover;border-radius:4px;">
                                        <button type="submit"
                                                form="delete-product-main-image"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('{{ __('app.confirm_delete_text') }}')">
                                            <i class="fa fa-trash"></i> {{ __('app.delete') }}
                                        </button>
                                    </div>
                                @endif
                                <input type="file" name="image" accept="image/*"
                                       class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('app.product_images') }}</label>
                                <input type="file" name="images[]" accept="image/*" multiple
                                       class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
                                <small class="text-muted">{{ __('app.product_images_hint') }}</small>
                                @error('images')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @error('images.*')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            @if($product->images->isNotEmpty())
                            <div class="col-md-12 mb-3">
                                <label class="form-label">{{ __('app.current_product_images') }}</label>
                                <div class="product-gallery-grid">
                                    @foreach($product->images as $image)
                                        <div class="product-gallery-card">
                                            <a href="{{ asset('storage/'.$image->path) }}" target="_blank" class="product-gallery-thumb">
                                                <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $product->name }}">
                                            </a>
                                            <button type="submit"
                                                    form="delete-product-image-{{ $image->id }}"
                                                    class="btn btn-sm btn-danger w-100"
                                                    onclick="return confirm('{{ __('app.confirm_delete_text') }}')">
                                                <i class="fa fa-trash"></i> {{ __('app.delete') }}
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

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

                    @foreach($product->images as $image)
                        <form id="delete-product-image-{{ $image->id }}"
                              action="{{ route('product-images.destroy', $image) }}"
                              method="POST"
                              class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach

                    @if($product->image)
                        <form id="delete-product-main-image"
                              action="{{ route('products.image.destroy', $product) }}"
                              method="POST"
                              class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
