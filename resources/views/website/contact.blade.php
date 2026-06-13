@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')





  <!-- ===============>> Contact section start here <<================= -->
  <div class="contact padding-bottom">
    <div class="container">
      <div class="contact__wrapper">
        <div class="row g-5">
          <div class="col-md-5">
            <div class="contact__info" data-aos="fade-right" data-aos-duration="1000">
              <div class="contact__social">
                <h3>{{ __('menu.let’s') }} <span>{{ __('menu.get_in_touch') }}</span>
                 {{ __('menu.with_us') }} </h3>
                <ul class="social">
                @foreach ($socialLinks as $social )
                    <li class="social__item">
                        <a href="{{$social->url}}" class="social__link social__link--style1"><i class="{{$social->icon}}"></i></a>
                    </li>
                @endforeach
                </ul>
              </div>

            </div>
          </div>
          <div class="col-md-7">
            <div class="contact__form">
              <form method="POST" action="{{ route('contact.message') }}" enctype="multipart/form-data"ata-aos="fade-left" data-aos-duration="1000">
                @csrf
                <div class="row g-4">
                  <div class="col-12">
                    <div>
                      <label for="name" class="form-label">{{ __('menu.full_name') }}</label>
                      <input class="form-control" name="name" type="text" id="name" value="{{ old('name') }}" placeholder="{{ __('menu.full_name') }}">
                    </div>
                       @error('name')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>
                  <div class="col-12">
                    <div>
                      <label for="email" class="form-label">{{ __('menu.email') }}</label>
                      <input class="form-control" name="email" type="email" value="{{ old('email') }}" id="email" placeholder="{{ __('menu.enter_your_email') }}">
                    </div>
                       @error('email')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>
                  <div class="col-12">
                    <div>
                      <label for="textarea" class="form-label">{{ __('menu.message') }}</label>
                      <textarea cols="30" rows="5" name="message" class="form-control" id="textarea"
                        placeholder="{{ __('menu.enter_your_message') }}"> {{ old('message') }}</textarea>
                    </div>
                       @error('message')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>
                  
                  <div class="col-12">
                {!! NoCaptcha::display() !!}
                @error('g-recaptcha-response')
                    <span class="text-danger d-block mt-2">{{ $message }}</span>
                @enderror
            </div>
                </div>
                <button type="submit" class="trk-btn trk-btn--border trk-btn--primary mt-4 d-block">{{ __('menu.contact_us_now') }}</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>


  </div>
  <!-- ===============>> Contact section start here <<================= -->




@endsection
