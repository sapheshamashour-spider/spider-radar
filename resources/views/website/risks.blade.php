@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')
  <section class="padding-bottom padding-top">

<div class="terms-container">

    <h1 class="title">{{ __('menu.risk-disclosure') }}</h1>

    <div class="section">
        <p>
           {!! $risks->{'value_' . $locale} !!}
        </p>
    </div>


</div>

  </section>
@endsection
