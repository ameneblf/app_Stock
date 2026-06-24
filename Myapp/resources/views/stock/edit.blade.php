@extends('layouts.default-layout.master')

@section('title', __('app.edit_movement'))

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>{{ __('app.edit_movement') }}</h3>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">{{ __('app.dashboard') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('stock.history') }}">{{ __('app.history') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ __('app.edit') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('app.edit_movement') }} #{{ $stockMovement->id }}</h5>
                </div>
                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('stock.update', $stockMovement->id) }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        {{-- Product (read-only) --}}
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">{{ __('app.product') }}</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control"
                                       value="{{ $stockMovement->product->name }}" disabled>
                            </div>
                        </div>

                        {{-- Type (read-only) --}}
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">{{ __('app.type') }}</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control"
                                       value="{{ $stockMovement->type }}" disabled>
                            </div>
                        </div>

                        {{-- Bon Number --}}
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">
                                {{ $stockMovement->type === 'IN' ? __('app.bon_number_in') : __('app.bon_number_out') }}
                            </label>
                            <div class="col-sm-9">
                                <input type="text" name="bon_number"
                                       class="form-control @error('bon_number') is-invalid @enderror"
                                       value="{{ old('bon_number', $stockMovement->bon_number) }}">
                                @error('bon_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Quantity --}}
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">{{ __('app.quantity') }}</label>
                            <div class="col-sm-9">
                                <input type="number" name="quantity" min="1"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       value="{{ old('quantity', $stockMovement->quantity) }}">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Reason --}}
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">{{ __('app.reason') }}</label>
                            <div class="col-sm-9">
                                <input type="text" name="reason"
                                       class="form-control @error('reason') is-invalid @enderror"
                                       value="{{ old('reason', $stockMovement->reason) }}">
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Image Bon --}}
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">
                                {{ __('app.image_bon') }}
                            </label>
                            <div class="col-sm-9">
                                @php
                                    $currentImage = $stockMovement->type === 'IN'
                                        ? $stockMovement->image_bon_entree
                                        : $stockMovement->image_bon_sortie;
                                @endphp

                                @if($currentImage)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $currentImage) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $currentImage) }}"
                                                 style="height:80px; border-radius:4px;">
                                        </a>
                                    </div>
                                @endif

                                <input type="file" name="image_bon"
                                       class="form-control @error('image_bon') is-invalid @enderror"
                                       accept="image/*">
                                @error('image_bon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="form-group row">
                            <div class="col-sm-9 offset-sm-3">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('app.save') }}
                                </button>
                                <a href="{{ route('stock.history') }}" class="btn btn-light ml-2">
                                    {{ __('app.cancel') }}
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection