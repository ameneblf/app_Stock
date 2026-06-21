@extends('layouts.default-layout.master')

@section('title')
    {{ __('app.profile') }}
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('breadcrumb_title')
            <h3>{{ __('app.profile') }}</h3>
        @endslot
        <li class="breadcrumb-item">{{ __('app.dashboard') }}</li>
        <li class="breadcrumb-item active">{{ __('app.profile') }}</li>
    @endcomponent

    <div class="container-fluid">
        <div class="row">
            <!-- Profile Information -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>{{ __('app.profile_information') }}</h5>
                        <span class="f-light">{{ __('app.profile_information_desc') }}</span>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Update Password -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>{{ __('app.update_password') }}</h5>
                        <span class="f-light">{{ __('app.update_password_desc') }}</span>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <!-- Delete Account -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="txt-danger">{{ __('app.delete_account') }}</h5>
                        <span class="f-light">{{ __('app.delete_account_desc') }}</span>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection