

@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')

  <!-- ===============>> account start here <<================= -->
  <section class="account padding-top padding-bottom">
    <div class="container">
      <div class="account__wrapper" data-aos="fade-up" data-aos-duration="800">
        <div class="row g-4">
          <div class="col-lg-12">
            <div class="account__content account__content--style1">

              <!-- account tittle -->
              <div class="account__header">
                <h2>{{ __('menu.welcome_back') }}!</h2>
                {{-- <p>Hey there! Ready to log in? Just enter your username and password below and you'll be back in action
                  in no time. Let's go!</p> --}}
              </div>

              <!-- account social -->
              <div class="account__social">
                <a href="{{ route('google.redirect') }}" class="account__social-btn"><span><img src="{{ url('/') }}/design/website/images/others/google.svg"
                      alt="google icon"></span>
                  Continue with google
                </a>
              </div>

              <!-- account divider -->
              <div class="account__divider account__divider--style1">
                <span>or</span>
              </div>

              <!-- account form -->
              <form class="account__form needs-validation"  action="{{ route('login.submit.user') }}" method="post" >
                @csrf
                <div class="row g-4">
                  <div class="col-12">
                    <div>
                      <label for="account-email" class="form-label"> {{ __('menu.email') }}</label>
                      <input type="email" name="email" class="form-control" id="account-email" placeholder=" {{ __('menu.enter_your_email') }}"
                        required>
                        @error('email')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                  </div>
                  <div class="col-12">
    <div class="form-pass">
        <label for="account-pass" class="form-label">
            {{ __('menu.password') }}
        </label>

        <input
            type="password"
            name="password"
            class="form-control showhide-pass"
            id="account-pass"
            placeholder="{{ __('menu.password') }}"
            required>
        @error('password')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
        <button type="button" id="btnToggle" class="form-pass__toggle">
            <i id="eyeIcon" class="fa fa-eye"></i>
        </button>
    </div>
</div>
                </div>

                <div class="account__check">

                  <div class="account__check-remember">
                    <input type="checkbox" class="form-check-input" value="" id="terms-check">
                    <label for="terms-check" class="form-check-label">
                       {{ __('menu.remember_me') }}
                    </label>
                  </div>
                  {{-- <div class="account__check-forgot">
                    <a href="forgot-pass.html">Forgot Password?</a>
                  </div> --}}
                </div>

                <button type="submit" class="trk-btn trk-btn--border trk-btn--primary d-block mt-4"> {{ __('menu.sign_in') }}</button>
              </form>


              <div class="account__switch">
                <p> {{ __('menu.dont_have_an_account') }}<a href="{{route('showSignup')}}"> {{ __('menu.sign_up') }}</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </section>
  <!-- ===============>> account end here <<================= -->
<script>
document.getElementById("btnToggle").addEventListener("click", function () {

    let password = document.getElementById("account-pass");
    let eyeIcon  = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
    } else {
        password.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    }

});
</script>
@endsection
