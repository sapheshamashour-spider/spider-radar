

@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')
@php
    $user = auth()->user();
@endphp
  <!-- ===============>> account start here <<================= -->
  <section class="account padding-top padding-bottom sec-bg-color2">
    <div class="container">
      <div class="account__wrapper" data-aos="fade-up" data-aos-duration="800">
        <div class="account__inner">
          <div class="row align-items-center">
            <div class="col-lg-6">
              <div class="account__thumb">
                <img src="{{ url('/') }}/design/website/images/account/1.png" alt="account-image" >
              </div>
            </div>
            <div class="col-lg-6">
              <div class="account__content account__content--style2">

                <!-- account tittle -->
                <div class="account__header">
                  <h2>{{ __('menu.update_profile') }}</h2>
                @auth

                @if(auth()->user()->status == 'waiting')

                <div class="alert alert-warning text-center">
                 {{ __('menu.alert_1') }}   <br>
                   {{ __('menu.alert_2') }}
                </div>

                @elseif(auth()->user()->status == 'waiting_for_edit')

                <div class="alert alert-danger text-center">
                   {{ __('menu.alert_3') }}    <br>
                   {{ __('menu.alert_4') }}
                </div>

                @elseif(auth()->user()->status == 'active')

                <div class="alert alert-success text-center">
                  {{ __('menu.alert_5') }}     <br>
                  {{ __('menu.alert_6') }}      {{ auth()->user()->trial_end }}
                </div>

                @elseif(auth()->user()->status == 'expired')

                <div class="alert alert-dark text-center">
                  {{ __('menu.alert_7') }}
                </div>

                @endif

                @endauth
                </div>


                <!-- account form -->
             <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-12">
                        <label class="form-label">{{ __('menu.full_name') }} </label>
                        <input type="text" name="name" class="form-control"
                            value="{{ auth()->user()->name }}">
                    </div>
                    <!-- Email -->
                    <div class="col-12">
                        <label class="form-label"> {{ __('menu.email') }}</label>
                        <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly>
                    </div>
                    <!-- Country -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('menu.country') }}</label>
                        <input type="text" id="country" name="country" class="form-control"placeholder="{{ __('menu.Choose_Country') }}" value="{{ old('country', auth()->user()->country ?? '') }}"/>
                    </div>
                    <!-- Gender -->
                    <div class="col-12 col-md-6">
                        <label class="form-label"> {{ __('menu.gender') }}</label>
                        
                        <select name="gender" class="form-control">
                            <option value="">{{ __('menu.gender') }}</option>
                            <option value="male" {{ auth()->user()->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ auth()->user()->gender == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <!-- Date of Birth -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('menu.date_of_birth') }}</label>
                        <input type="date"  max="9999-12-31" name="date_of_birth" class="form-control" value="{{ auth()->user()->date_of_birth }}">
                    </div>
                    <!-- TradingView -->
                    <div class="col-12 col-md-6">
                        <label class="form-label">{{ __('menu.tradingView_username') }}</label>
                        <input type="text" name="tradingview_username" class="form-control" value="{{ $user->tradingview_username }}"@if($user->status == 'active') readonly @endif>
                        @if($user->status == 'active')
                            <small class="text-danger">
                                You cannot change this after activation
                            </small>
                        @endif
                    </div>
                </div>

                <button type="submit" class="trk-btn trk-btn--primary mt-4">
                     {{ __('menu.update_profile') }}
                </button>
            </form>


              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> account end here <<================= -->







@endsection
