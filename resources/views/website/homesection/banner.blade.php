
  <!-- ===============>> Banner section start here <<================= -->
{{--<section class="banner banner--style1 grid-bg">
    <div class="banner__bg">
      {{-- <div class="banner__bg-element">
        <img src="{{ url('/') }}/design/website/images/banner/home1/bg.png" alt="section-bg-element" class="dark d-none d-lg-block">
        <span class="bg-color d-lg-none"></span>
      </div> --}}
    {{--</div>
    <div class="container">
      <div class="banner__wrapper">
        <div class="row gy-5 gx-4">
          <div class="col-lg-6 col-md-7">
            <div class="banner__content" data-aos="fade-right" data-aos-duration="1000">
              <div class="banner__content-coin">
                <img src="{{ url('/') }}/design/website/images/banner/home1/3.png" alt="coin icon">
              </div>

              <h1 class="banner__content-heading">{{ $hero->{'title_' . $locale} }}
                 <span>{{ $hero->{'highlight_text_' . $locale} }}</span></h1>
              <p class="banner__content-moto">{{ $hero->{'description_' . $locale} }}
              </p>
              <div class="banner__btn-group btn-group">
                <a href="{{ $hero->button_one_url }}" class="trk-btn trk-btn--primary trk-btn--arrow">{{ $hero->{'button_one_text_' . $locale} }}
                  <span><i class="fa-solid fa-arrow-right"></i></span> </a>

                <a href="{{ $hero->button_two_url }}"
                  class="trk-btn trk-btn--outline22" data-fslightbox>
                  <span class="style1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                      viewBox="0 0 24 24" fill="none">
                      <g clip-path="url(#clip0_1397_814)">
                        <path
                          d="M10.5547 7.03647C9.89015 6.59343 9 7.06982 9 7.86852V16.1315C9 16.9302 9.89015 17.4066 10.5547 16.9635L16.7519 12.8321C17.3457 12.4362 17.3457 11.5638 16.7519 11.1679L10.5547 7.03647Z"
                          stroke="#A4FD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>
                      <rect x="-0.75" y="0.75" width="22.5" height="22.5" rx="11.25" transform="matrix(-1 0 0 1 22.5 0)"
                        stroke="#A4FD5" stroke-width="1.5" />
                      <defs>
                        <clipPath id="clip0_1397_814">
                          <rect width="24" height="24" fill="white" />
                        </clipPath>
                      </defs>
                    </svg></span> {{ $hero->{'button_two_text_' . $locale} }}
                </a>
              </div>
              <div class="banner__content-social">
                <p>{{ $hero->{'follow_text_' . $locale} }} </p>
                <ul class="social">

                    @foreach ($socialLinks as $social )
                        <li class="social__item">
                            <a href="{{$social->url}}" class="social__link social__link--style1 {{ $social->sort == 0 ? 'active' : '' }}"><i class="{{$social->icon}}"></i></a>
                        </li>

                    @endforeach

                </ul>
              </div>
            </div>
          </div>
          <div class="col-lg-6 col-md-5">
            <div class="banner__thumb" data-aos="fade-left" data-aos-duration="1000">
              <img src="{{ asset('public/storage/' . $hero->image) }}"  alt="banner-thumb" >
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="banner__shape">
      <span class="banner__shape-item banner__shape-item--1"><img src="{{ url('/') }}/design/website/images/banner/home1/4.png"
          alt="shape icon"></span>
    </div>

  </section> --}}
  <!-- ===============>> Banner section end here <<================= -->


<section class="hero-text-section">

    <h1 class="hero-main-title">
        {{ $hero->{'title_' . $locale} }}
    </h1>

    <h2 class="hero-sub-title">
       {{ $hero->{'highlight_text_' . $locale} }}
    </h2>

    <p class="hero-desc-one">
       {{ $hero->{'description_' . $locale} }}
    </p>

    <p class="hero-desc-two">
    {{ $hero->{'des_' . $locale} }}
    </p>

</section>
<div class="social-sidebar">

    {{-- <a href="#" target="_blank" class="social-icon">
        <i class="fab fa-twitter"></i>
    </a>

    <a href="#" target="_blank" class="social-icon">
        <i class="fab fa-linkedin-in"></i>
    </a>

    <a href="#" target="_blank" class="social-icon">
        <i class="fab fa-youtube"></i>
    </a>

    <a href="#" target="_blank" class="social-icon">
        <i class="fab fa-telegram-plane"></i>
    </a> --}}
                    @foreach ($socialLinks as $social )
                    <a href="{{$social->url}}" class="social-icon"><i class="{{$social->icon}}"></i></a>

                    @endforeach

</div>
