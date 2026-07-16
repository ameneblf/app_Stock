@extends('layouts.default-layout.master')

@section('title', __('app.product'))

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ $product->name }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">{{ __('app.products') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('app.view') }}</li>
                </ol>
            </div>
            <div class="col-sm-6 text-end">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                    <i class="fa fa-pencil"></i> {{ __('app.edit') }}
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    {{ __('app.cancel') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.image') }}</h5>
                </div>
                <div class="card-body">
                    @if($product->image)
                        <a href="{{ asset('storage/'.$product->image) }}" target="_blank" class="product-show-main-image">
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                        </a>
                    @else
                        <div class="product-show-empty-image">
                            <i data-feather="image"></i>
                            <span>{{ __('app.image') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.product') }}</h5>
                </div>
                <div class="card-body">
                    <div class="product-detail-grid">
                        <div>
                            <span>{{ __('app.name') }}</span>
                            <strong>{{ $product->name }}</strong>
                        </div>
                        <div>
                            <span>{{ __('app.reference') }}</span>
                            <strong>{{ $product->reference ?? '—' }}</strong>
                        </div>
                        <div>
                            <span>{{ __('app.category') }}</span>
                            <strong>{{ $product->category->name ?? '—' }}</strong>
                        </div>
                        <div>
                            <span>{{ __('app.color') }}</span>
                            <strong>@include('products.partials.color-pill', ['color' => $product->color])</strong>
                        </div>
                        <div>
                            <span>{{ __('app.quantity') }}</span>
                            <strong>{{ $product->quantity }}</strong>
                        </div>
                        <div>
                            <span>{{ __('app.minimum_quantity') }}</span>
                            <strong>{{ $product->minimum_quantity }}</strong>
                        </div>
                        <div>
                            <span>{{ __('app.length') }}</span>
                            <strong>{{ $product->length ?? '—' }}</strong>
                        </div>
                        <div>
                            <span>{{ __('app.width') }}</span>
                            <strong>{{ $product->width ?? '—' }}</strong>
                        </div>
                        <div>
                            <span>{{ __('app.thickness') }}</span>
                            <strong>{{ $product->thickness ?? '—' }}</strong>
                        </div>
                        <div>
                            <span>{{ __('app.location') }}</span>
                            <strong>{{ $product->location ?? '—' }}</strong>
                        </div>
                        <div>
                            <span>{{ __('app.status') }}</span>
                            <strong>
                                @if($product->status)
                                    <span class="badge badge-light-success">{{ __('app.active') }}</span>
                                @else
                                    <span class="badge badge-light-danger">{{ __('app.inactive') }}</span>
                                @endif
                            </strong>
                        </div>
                    </div>

                    @if($product->description)
                    <hr>
                    <h6>{{ __('app.description') }}</h6>
                    <p class="mb-0">{{ $product->description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.product_images') }}</h5>
                </div>
                <div class="card-body">
                    @if($product->images->isNotEmpty())
                        <div class="product-gallery-grid product-show-gallery">
                            @foreach($product->images as $image)
                                <a href="{{ asset('storage/'.$image->path) }}" target="_blank" class="product-gallery-item">
                                    <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $product->name }}">
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">{{ __('app.no_product_images') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
