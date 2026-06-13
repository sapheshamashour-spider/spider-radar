@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')
    @include('website.homesection.countdown')
     <section class="pricing product">
    <div class="section-header section-header--max50">
      <h2 class="mb-10 mt-minus-5"> {{ $headers->{'title_' . $locale} }}</h2>
      <p> {{ $headers->{'des_' . $locale} }}</p>
    </div>
    <div class="container">
      <div class="pricing__wrapper">
        <div class="row g-4 align-items-center">
        @foreach ($plans as $plan)
            @php
                $featuresValue = old('features_' . $locale, $plan->{'features_' . $locale});
                $features = $featuresValue
                    ? preg_split('/\r\n|\r|\n/', $featuresValue)
                    : [''];
            @endphp
          <div class="col-md-6 col-lg-3">
            <div class="pricing__item " data-aos="fade-up" data-aos-duration="1000">
          <div class="pricing__item-inner">
                <div class="pricing__item-content">
                  <!-- pricing top part -->
                  <div  style="    text-align: center;">
                    <img style="height:150px" src="{{ asset('public/storage/' . $plan->image) }}" alt="{{$plan->title_en}}">
                  </div>
                  <div class="pricing__item-top" >
                    <h6 class="mb-15" style="color:{{$plan->color}}">{{ $plan->{'title_' . $locale} }}</h6>
                     <p>{{ $plan->{'subtitle_' . $locale} }}</p>

                    <p class="mb-10 mt-minus-5" style="    height: 100px;">{{ $plan->{'des_' . $locale} }}</p>
                  </div>
                  <!-- pricing middle part -->
                  <div class="pricing__item-middle">
                    <h6 class="mb-15" style="color:{{$plan->color}}">Key Features</h6>
                    <ul class="pricing__list">
                        @foreach($features as $feature)
                            @if(trim($feature))
                      <li class="pricing__list-item"  ><span><img src="{{ url('/') }}/design/website/images/icon/check.svg" alt="check" ></span> {{ $feature }}</li>
                            @endif
                        @endforeach
                    </ul>
                  </div>

                  <!-- pricing bottom part -->

                </div>
              </div>
            </div>
          </div>
        @endforeach

        </div>
      </div>
    </div>
    <div class="pricing__shape">
      <span class="pricing__shape-item pricing__shape-item--1"> <span></span> </span>
      <span class="pricing__shape-item pricing__shape-item--2"> <img src="{{ url('/') }}/design/website/images/icon/1.png" alt="shape-icon">
      </span>
    </div>

  </section>
          @include('website.homesection.button_try')

@endsection
