@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')
  <section class="padding-bottom padding-top">

<div class="terms-container">

    <h1 class="title">{{ __('menu.privacy_policy') }}</h1>
    @foreach ($privacys as $privacy)

    <div class="section">
        <h3>{{$privacy->order}}.  {{ $privacy->{'title_' . $locale} }}</h3>
        <p>
           {!! $privacy->{'content_' . $locale} !!}
        </p>
    </div>
    @endforeach


</div>

  </section>
@endsection
