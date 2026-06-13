@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')

  <section class="about-section padding-bottom">

    <div class="about-header">

        <h1>
            <span>{{ $about->{'title_' . $locale} }}</span>
        </h1>

        <p> {{ $about->{'description_' . $locale} }}
        </p>
    </div>

    <div class="about-cards">

        <div class="card vision">
            <div class="icon">🎯</div>
            <h3> {{ $about->{'vision_' . $locale} }}</h3>
            <p>{{ $about->{'vision_des_' . $locale} }} </p>
        </div>

        <div class="card challenge">
            <div class="icon">💡</div>
            <h3>{{ $about->{'challenge_' . $locale} }}</h3>
            <p>{{ $about->{'challenge_des_' . $locale} }}  </p>
        </div>

    </div>

</section>
  <!-- ===============>> About section start here <<================= -->

    {{-- @include('website.homesection.partner') --}}
    @include('website.homesection.services')

@endsection
