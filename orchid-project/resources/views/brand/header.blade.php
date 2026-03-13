@push('head')
<link
    href="{{asset('img/favicon.svg')}}"
    id="favicon"
    rel="icon">
@endpush

<div class="h2 d-flex align-items-center">
    @auth
    <x-orchid-icon path="bs.house" class="d-inline d-xl-none" />
    @endauth

    <p class="my-0 {{ auth()->check() ? 'd-none d-xl-block' : '' }}">
        @if(auth()->check())
        <img style="width: 50%;object-fit:contain;" src="{{asset('img/logo-light.svg')}}">
        @else
        <img style="width: 100%;object-fit:contain;scale:0.6;" src="{{asset('img/logo-light.svg')}}">
        @endif
    </p>
</div>