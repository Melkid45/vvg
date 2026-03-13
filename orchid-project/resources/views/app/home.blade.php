@extends('layouts.app')

@section('content')
<section
    class="masthead -type-1 bg-dark-1 js-masthead-type-1 js-shapes">
    <div class="container-fluid">
        <div class="masthead__content layout-pt-sm z-3">
            <div class="row justify-content-center">
                <div
                    class="col-xl-8 offset-xl-1 col-lg-9 offset-lg-1 col-md-9 sm:px-24">
                    @if(@isset($hero->title))
                    <div data-split="lines" data-split-page-reveal>
                        <h1 class="masthead__title fw-700 text-white js-title">
                            {{ $hero->title }}
                        </h1>
                    </div>
                    @endif
                    @if(@isset($hero->description))
                    <p
                        class="masthead__text text-light mt-40 md:mt-32 sm:mt-24 js-text">
                        {{ $hero->description }}
                    </p>
                    @endif
                    @if(@isset($hero->button))
                    <div class="masthead__button mt-40 sm:mt-32 js-button">
                        <a
                            href="{{$hero->button_link}}"
                            class="button -md -outline-white text-white">
                            {{ $hero->button }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if(@isset($hero->scroll))
    <div class="ui-element -bottom-right sm:d-none js-ui">
        <button
            type="button"
            class="ui-element__scroll text-white js-ui-scroll-button">
            {{ $hero->scroll }}
            <i class="icon" data-feather="arrow-down"></i>
        </button>
    </div>
    @endif
</section>

<section class="layout-pt-2xl layout-pb-md">
    <div data-anim-wrap class="container">
        <div class="row justify-content-between">
            <div class="col-xl-4 col-lg-5 col-md-8">
                <div class="sectionHeading -sm">
                    @if(@isset($about->title))
                    <p class="sectionHeading__subtitle -light">{{$about->title}}</p>
                    @endif
                    @if(@isset($about->description))
                    <h2
                        class="sectionHeading__title leading-sm text-white fw-600">
                        Development and design partner since 2020.
                    </h2>
                    @endif
                </div>
            </div>
            @if(@isset($about->items))
            <div class="col-lg-7 md:mt-64 sm:mt-48">
                <div class="row x-gap-72 y-gap-60">
                    @foreach($about->items as $item)
                    <div class="col-md-6">
                        <div
                            data-anim-child="counter"
                            data-counter="{{$item['number']}}"
                            data-counter-add="+"
                            class="counter">
                            @if(@isset($item['number']))
                            <h2
                                class="number -lg -left fw-300 text-accent js-counter-num">
                                0+
                            </h2>
                            @endif
                            @if(@isset($item['title']))
                            <h3 class="text-xl fw-500 text-white mt-32">
                                {{ $item['title'] }}
                            </h3>
                            @endif
                            @if(@isset($item['description']))
                            <p class="text-light mt-12">
                                {{ $item['description'] }}
                            </p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@if(@isset($works))
<section class="layout-pt-md layout-pb-md bg-dark-1">
    <div class="container">
        <div class="row x-gap-32 y-gap-32">
            @foreach($works as $work)
            <div class="col-lg-3 col-sm-6">
                <a href="{{$work->link}}"
                    data-anim="slide-up delay-1"
                    class="clientsItem -hover -light ratio ratio-3:2 border-light rounded-4">
                    @if(@isset($work->logo))
                    <div class="clientsItem__img">
                        <img
                            class="col-7"
                            src="{{ image_url($work->logo) }}"
                            alt="{{ $work->name ?? 'Client logo' }}" />
                    </div>
                    @endif
                    @if(@isset($work->name))
                    <div class="clientsItem__content">
                        <h5 class="clientsItem__title text-xl">
                            {{ $work->name }}
                        </h5>
                    </div>
                    @endif
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<section class="layout-pt-md layout-pb-md" id="services">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-4 col-md-8">
                <div class="sectionHeading -sm">
                    @if(@isset($services->title))
                    <p class="sectionHeading__subtitle -light">{{$services->title}}</p>
                    @endif
                    @if(@isset($services->description))
                    <h2 class="sectionHeading__title leading-sm text-white">
                        {{ $services->description }}
                    </h2>
                    @endif
                </div>
            </div>
            @if(@isset($services->items))
            <div class="col-lg-7">
                <div class="row x-gap-72 y-gap-72 md:mt-48">
                    @foreach($services->items as $item)
                    <div class="col-md-6">
                        <div class="serviceCard">
                            <div class="serviceCard__content">
                                @if(@isset($item['icon']))
                                <div class="d-flex align-items-center ml-minus-4">
                                    <div
                                        class="px-20 py-20 bg-dark-1 shadow-dark rounded-full">
                                        <i
                                            class="size-sm str-width-md text-accent"
                                            data-feather="{{$item['icon']}}"></i>
                                    </div>
                                </div>
                                @endif
                                @if(@isset($item['title']))
                                <h3
                                    class="serviceCard__title text-2xl fw-500 text-white mt-32">
                                    {{ $item['title'] }}
                                </h3>
                                @endif
                                @if(@isset($item['description']))
                                <p class="serviceCard__text text-light mt-12">
                                    {{ $item['description'] }}
                                </p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@if(@isset($pricing))
<section class="layout-pt-md layout-pb-md" id="pricing">
    <div data-anim-wrap class="container">
        <div class="row justify-content-center text-center">
            <div class="col-xl-7 col-lg-9">
                <div data-anim-child="slide-up" class="sectionHeading -lg">
                    @if(@isset($price->soft_title))
                    <p class="sectionHeading__subtitle text-white">{{$price->soft_title}}</p>
                    @endif
                    @if(@isset($price->title))
                    <h2 class="sectionHeading__title text-white">{{$price->title}}</h2>
                    @endif
                </div>
            </div>
        </div>

        <div class="row x-gap-40 y-gap-40 layout-pt-md">
            @foreach($pricing as $item)
            <div class="col-lg-4 col-md-6">
                <div
                    data-anim-child="slide-up delay-{{ $loop->index + 2 }}"
                    class="priceCard py-40 px-40 rounded-base {{ $loop->index == 1 ? 'shadow-light' : '' }} bg-dark-1">
                    <div class="priceCard__content">
                        
                        @if(@isset($item->plan))
                        <h3 class="priceCard__title text-2xl fw-500 text-white">
                            {{ $item->plan }}
                        </h3>
                        @endif
                        @if(@isset($item->price))
                        <h3
                            class="priceCard__price number -md text-white fw-600 mt-24">
                            {{ $item->price }}
                        </h3>
                        @endif
                        @if(@isset($item->rate))
                        <p
                            class="priceCard__badge -light text-white text-sm fw-500 mt-32">
                            {{ $item->rate }}
                        </p>
                        @endif
                        @if(@isset($item->description))
                        <p class="text-white fw-500 mt-24">
                            {{ $item->description }}
                        </p>
                        @endif
                        @if(@isset($item->attrs))
                        <ul class="priceCard__list mt-24">
                            @foreach($item->attrs as $attr)
                            <li>
                                <p class="text-light">{{$attr['Item']}}</p>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<section class="layout-pt-md layout-pb-lg">
    <div class="container">
        <div
            data-anim="slide-up delay-3"
            class="row justify-content-center">
            <div class="col-xl-10">
                <div class="sectionHeading -lg">
                    <p class="sectionHeading__subtitle text-white">Hire Us</p>
                    <h1 class="sectionHeading__title leading-sm text-white">
                        Got a project to discuss?
                    </h1>
                </div>
            </div>

            <div class="w-1/1"></div>

            <div class="col-xl-10 mt-48 sm:mt-32">
                <div class="contact-form -type-1">
                    <form
                        class="row x-gap-40 y-gap-32 js-ajax-form -light"
                        method="POST"
                        action="{{ route('contact.submit') }}"
                        data-message-success="Thanks, your enquiry has been sent. We'll get back to you soon."
                        data-message-error="Something went wrong. Please contact us directly at <a href='mailto:{{ e(optional(\App\Models\Contact::query()->first())->email ?: config('mail.from.address')) }}'>{{ optional(\App\Models\Contact::query()->first())->email ?: config('mail.from.address') }}</a>.">
                        @csrf
                        <input type="hidden" name="form_started_at" value="{{ now()->timestamp }}">
                        <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                            <label>
                                Company
                                <input type="text" name="company" tabindex="-1" autocomplete="off" />
                            </label>
                        </div>
                        <div class="col-lg-6">
                            <label class="js-input-group">
                                Name
                                <input
                                    type="text"
                                    name="name"
                                    data-required
                                    placeholder="Fill in your name" />
                                <span class="form__error"></span>
                            </label>
                        </div>

                        <div class="col-lg-6">
                            <label class="js-input-group">
                                Your phone number (optional)
                                <input
                                    type="text"
                                    name="phone"
                                    inputmode="tel"
                                    placeholder="Phone number" />
                                <span class="form__error"></span>
                            </label>
                        </div>

                        <div class="col-lg-6">
                            <label class="js-input-group">
                                Email
                                <input
                                    type="email"
                                    name="email"
                                    data-required
                                    placeholder="Fill in your email" />
                                <span class="form__error"></span>
                            </label>
                        </div>

                        <div class="col-lg-6">
                            <label class="js-input-group">
                                Subject
                                <input
                                    type="text"
                                    name="subject"
                                    placeholder="What are you looking for?" />
                                <span class="form__error"></span>
                            </label>
                        </div>

                        <div class="col-12">
                            <label class="js-input-group">
                                Message
                                <textarea
                                    name="message"
                                    data-required
                                    rows="2"
                                    placeholder="Fill in your message"></textarea>
                                <span class="form__error"></span>
                            </label>
                        </div>

                        <div class="col-12 ajax-form-alert js-ajax-form-alert" aria-live="polite">
                            <div class="ajax-form-alert__content"></div>
                        </div>

                        <div class="col-12">
                            <button class="button -md -white text-black">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection