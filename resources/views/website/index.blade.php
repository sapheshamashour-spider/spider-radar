@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp
{{-- @section('meta')
<meta name="robots" content="index,follow"/>
<meta name="language" content="{{ $current_lang }}"/>
    @foreach ($abouts as $about)
        <meta name="keywords" content="{!!  $current_lang == 'ar' ? $about->meta_keywords_ar : $about->meta_keywords_en !!}"/>
        <meta name="description" content = "{!! $about->meta_des_en  !!}"/>
    @endforeach
@endsection --}}
{{-- @section('title')
{!!  $current_lang == 'en' ? 'Home' : 'الرئيسية'  !!}  @endsection --}}

@section('content')
    @include('website.homesection.countdown')

    @include('website.homesection.banner')

    <section class="learn-section">
        <div class="learn-grid" >
            @foreach ($plans as $plan)
            <div class="learn-card">
                <h3 style="color:{{ $plan->color }}">{{ $plan->{'title_' . $locale} }} <span>({{ $plan->{'subtitle_' . $locale} }})</span></h3>
                <p>{{ $plan->{'des_' . $locale} }}</p>
            </div>
            @endforeach
        </div>
    </section>
    @include('website.homesection.button_try')

    @include('website.homesection.videoframe')
    @include('website.homesection.button_try_full')

    @include('website.homesection.plans')
    @include('website.homesection.faq')
    @include('website.homesection.legals')




@endsection
