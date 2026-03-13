@extends('platform::app')

@push('head')
    <meta name="turbo-cache-control" content="no-cache">
    <meta name="turbo-visit-control" content="reload">
    <link href="{{ asset('css/admin-login.css') }}" rel="stylesheet" data-turbo-track="reload">
@endpush

@section('body')
    <div class="admin-login-shell min-vh-100">
        <div class="admin-login-panel">
            <div class="admin-login-card-wrap">
                <a class="admin-login-brand" href="{{ Dashboard::prefix() }}">
                    @includeFirst([config('platform.template.header'), 'platform::header'])
                </a>

                <div class="admin-login-card">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
@endsection
