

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
          <div class="col-12">
            <div class="account__content account__content--style1">

              <!-- account tittle -->
              <div class="account__header">
                <h2>{{ __('menu.create_your_account') }}</h2>
                {{-- <p>Hey there! Ready to join the party? We just need a few details from you to get started. Let's do
                  this!</p> --}}
              </div>

              <!-- account social -->
              <div class="account__social">
                <a href="{{ route('google.redirect') }}?ref={{ request('ref') }}" class="account__social-btn">
                    <span><img src="{{ url('/') }}/design/website/images/others/google.svg"
                      alt="google icon"></span>
                  Continue with google
                </a>
              </div>

              <!-- account divider -->
              <div class="account__divider account__divider--style1">
                <span>or</span>
              </div>

              <!-- account form -->

            <form method="POST" class="account__form needs-validation"  action="{{ route('store.submit.user') }}" novalidate enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                  <div class="col-12 col-md-6">
                    <div>
                      <label for="first-name" class="form-label">{{ __('menu.full_name') }} </label>
                      <input class="form-control" name="name" type="text" id="name" placeholder="Ex. Jhon" value="{{ old('name') }}">
                    </div>
                    @error('name')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>

                  <div class="col-12 col-md-6">
                    <div>
                      <label for="account-email" class="form-label"> {{ __('menu.email') }}</label>
                      <input type="email" class="form-control" name="email" id="account-email" placeholder="{{ __('menu.enter_your_email') }}" required value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="form-pass">
                      <label for="account-pass" class="form-label"> {{ __('menu.password') }}</label>
                      <input type="password" class="form-control showhide-pass"  name="password" id="account-pass" placeholder=" {{ __('menu.password') }}"
                        required>

                      <button type="button" id="btnToggle" class="form-pass__toggle"><i id="eyeIcon1"
                          class="fa fa-eye"></i></button>
                    </div>
                    @error('password')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-pass">
                      <label for="account-cpass" class="form-label"> {{ __('menu.confirm_password') }}</label>
                      <input type="password" class="form-control showhide-pass" id="account-cpass" name="password_confirmation"
                        placeholder="Re-type password" required>

                      <button type="button" id="btnCToggle" class="form-pass__toggle"><i id="eyeIcon2"
                          class="fa fa-eye"></i></button>
                    </div>
                    @error('password_confirmation')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>

                  <div class="col-12 col-md-6">
                    <div>
                      <label for="first-name" class="form-label">  {{ __('menu.gender') }}</label>
                        <select name="gender" class="form-control">
                            <option value="">{{ __('menu.select') }}</option>
                            <option value="male" {{ old('gender') == 'Male' ? 'selected' : '' }}>{{ __('menu.male') }}</option>
                            <option value="female" {{ old('gender') == 'Female' ? 'selected' : '' }}>{{ __('menu.female') }}</option>
                        </select>
                    </div>
                    @error('gender')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>

                  <div class="col-12 col-md-6">
                    <div>
                      <label for="first-name" class="form-label"> {{ __('menu.date_of_birth') }}</label>
                      <input class="form-control" type="date"    max="9999-12-31" name="date_of_birth" value="{{ old('date_of_birth') }}">

                    </div>
                    @error('date_of_birth')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>

                  <div class="col-12 col-md-6">
                  <div>
                        <div class="form-group">
                      <label for="first-name" style="width:100%" class="form-label">  {{ __('menu.country') }}</label>
                          <input type="text" id="country" name="country" class="form-control"  placeholder="{{ __('menu.Choose_Country') }}"autocomplete="off" />    
                          </div>
                    </div>
                    @error('country')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>



                  <div class="col-12 col-md-6">
                    <div>
                        <label for="tradingview_username" class="form-label">  {{ __('menu.tradingView_username') }}</label>
                        <input type="text" class="form-control"name="tradingview_username" placeholder=" {{ __('menu.enter_username') }}">
                    </div>
                    @error('tradingview_username')
                        <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>

                </div>

            <div class="mb-3">
                {!! NoCaptcha::display() !!}
                @error('g-recaptcha-response')
                    <span class="text-danger d-block mt-2">{{ $message }}</span>
                @enderror
            </div>
                <input type="hidden" name="referral_code" id="referral_code">
                <button type="submit" class="trk-btn trk-btn--border trk-btn--primary d-block mt-4"> {{ __('menu.sign_up') }}</button>
              </form>


              <div class="account__switch">
                <p> {{ __('menu.don’t_have_an_account_yet?') }}<a href="{{route('showLogin')}}">  {{ __('menu.sign_in') }}</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </section>
  <!-- ===============>> account end here <<================= -->



<script>
document.addEventListener("DOMContentLoaded", function () {
    const ref = new URLSearchParams(window.location.search).get('ref');

    if (ref) {
        fetch('/save-referral', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ ref: ref })
        });
    }
});


document.addEventListener("DOMContentLoaded", function () {
    const ref = new URLSearchParams(window.location.search).get('ref');

    if (ref) {
        document.getElementById('referral_code').value = ref;
    }
});
</script>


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


<script>
document.getElementById("btnCToggle").addEventListener("click", function () {

    let password = document.getElementById("account-pass");
    let eyeIcon  = document.getElementById("eyeIcon");

    let passwordc = document.getElementById("account-cpass");



    if (passwordc.type === "password") {
        passwordc.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
    } else {
        passwordc.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    }

});



</script>
@endsection
