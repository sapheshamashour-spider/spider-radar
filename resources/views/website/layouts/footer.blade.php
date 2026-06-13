  <!-- ===============>> footer start here <<================= -->
  <footer class="footer ">
    <div class="container">
      <div class="footer__wrapper">
        <div class="footer__top footer__top--style1">
          <div class="row gy-5 gx-4">
            <div class="col-md-6">
              <div class="footer__about">
                <a href="index.html" class="footer__about-logo"  style="justify-content: center;">
                    <img src="{{ asset('public/storage/' . $settings->logo) }}" style="width: 100px; padding:15px" alt="Logo"></a>
                <p class="footer__about-moto " style="display: -webkit-box;
                        -webkit-line-clamp: 3;   /* عدد السطور */
                        -webkit-box-orient: vertical;
                        overflow: hidden;">{{ $about->{'description_' . $locale} }}</p>

              </div>
            </div>
            <div class="col-md-2 col-sm-4 col-6">
              <div class="footer__links">
                <div class="footer__links-tittle">
                  <h6> {{ __('menu.products') }}</h6>
                </div>
                <div class="footer__links-content">
                  <ul class="footer__linklist">
                    @foreach ($plans as $plan)
                    <li class="footer__linklist-item"><a href="{{route('products.front')}}">{{ $plan->{'title_' . $locale} }}</a></li>

                    @endforeach


                  </ul>
                </div>
              </div>

            </div>
            <div class="col-md-2 col-sm-4 col-6">
              <div class="footer__links">
                <div class="footer__links-tittle">
                  <h6> {{ __('menu.quick_links') }}</h6>
                </div>
                <div class="footer__links-content">
                  <ul class="footer__linklist">

                    <li class="footer__linklist-item"><a href="{{route('about.front')}}">{{ __('menu.about') }}</a></li>
                <li class="footer__linklist-item"><a href="{{route('learnings.front')}}">{{ __('menu.learning') }}</a></li>
                <li class="footer__linklist-item"><a href="{{route('faqs.front')}}">{{ __('menu.faq') }}</a></li>
                    <li class="footer__linklist-item"><a href="{{route('contact.front')}}">{{ __('menu.contact') }}</a></li>

                    </li>
                  </ul>
                </div>
              </div>

            </div>
            <div class="col-md-2 col-sm-4 col-6">
              <div class="footer__links">
                <div class="footer__links-tittle">
                  <h6>{{ __('menu.legal') }}</h6>
                </div>
                <div class="footer__links-content">
                  <ul class="footer__linklist">


                    <li class="footer__linklist-item"> <a href="{{route('privacys.front')}}">{{ __('menu.privacy_policy') }}</a></li>
                    <li class="footer__linklist-item"> <a href="{{route('terms.front')}}">{{ __('menu.Terms_of_Service') }}</a>
                    <li class="footer__linklist-item"> <a href="{{route('risks.front')}}">{{ __('menu.risk-disclosure') }} </a></li>

                  </ul>
                </div>
              </div>

            </div>


            </div>
          </div>
        </div>
        <div class="footer__bottom">
          <div class="footer__end">
            <div class="footer__end-copyright">
              <p class=" mb-0">© 2026 All Rights Reserved By <a href="#" target="_blank">Spider</a> </p>
            </div>
            <div>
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
      </div>
    </div>

  </footer>
  <!-- ===============>> footer end here <<================= -->

