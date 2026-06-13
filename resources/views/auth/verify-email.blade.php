@extends('website.layouts.app')

@section('content')



  <!-- ===============>> account start here <<================= -->
  <section class="account padding-top padding-bottom">
    <div class="container">
      <div class="account__wrapper" data-aos="fade-up" data-aos-duration="800">
        <div class="row g-4">
          <div class="col-12">
            <div class="account__content account__content--style1">

      
                        <h2 class="fw-bold mb-3">  {{ __('menu.verify_your_email') }}  </h2>
                        <p class="text-muted mb-4">
                              {{ __('menu.verify_Thanks') }} 
                            
                        </p>

                        @if (session('status') == 'verification-link-sent')
                            <div class="alert alert-success rounded-3 text-start">
                                {{ __('menu.verify_alert') }} 

                                
                            </div>
                        @endif

                        <div class="d-grid gap-3">
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <button type="submit" class="btn btn-dark w-100 rounded-3 py-2 fw-semibold">
                                     {{ __('menu.resend_verification_email') }} 
                                    
                                </button>
                            </form>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary w-100 rounded-3 py-2 fw-semibold">
                                     {{ __('menu.log_out') }} 
                                    
                                </button>
                            </form>
                        </div>

                        <div class="mt-4">
                            <small class="text-muted">
                                 {{ __('menu.verify_spam') }} 
                                
                            </small>
                        </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </section>
  <!-- ===============>> account end here <<================= -->


@endsection
