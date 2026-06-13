


  <!-- ===============>> About section start here <<================= -->
  <section class="about about--style1 ">
    <div class="container">
      <div class="about__wrapper">
        <div class="row gx-5  gy-4 gy-sm-0  align-items-center">
          <div class="col-lg-6">
            <div class="about__thumb pe-lg-5" data-aos="fade-right" data-aos-duration="800">
              <div class="about__thumb-inner">
                <div class="about__thumb-image floating-content">
                  <img  src="{{ asset('public/storage/' . $about->image) }}" alt="about-image">
                  <div class="floating-content__top-left" data-aos="fade-right" data-aos-duration="1000">
                    <div class="floating-content__item">
                      <h3> <span class="purecounter" data-purecounter-start="0" data-purecounter-end="{{$about->top_number}}">{{$about->top_number}}</span>
                       {{ __('menu.years') }}
                      </h3>
                      <p>{{ $about->{'top_title_' . $locale} }}</p>
                    </div>
                  </div>
                  <div class="floating-content__bottom-right" data-aos="fade-right" data-aos-duration="1000">
                    <div class="floating-content__item">
                      <h3> <span class="purecounter" data-purecounter-start="0" data-purecounter-end="{{$about->bottom_number}}">{{$about->bottom_number}}{{ __('menu.k') }} </span> {{ __('menu.k') }} +
                      </h3>
                      <p> {{ $about->{'bottom_title_' . $locale} }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="about__content" data-aos="fade-left" data-aos-duration="800">
              <div class="about__content-inner">
                <h2>{{ $about->{'title_' . $locale} }}</h2>

                <p class="mb-0">{{ $about->{'description_' . $locale} }}. </p>
                <a href="{{ $about->button_url }}" class="trk-btn trk-btn--border trk-btn--primary"> {{ $about->{'button_text_' . $locale} }} </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> About section start here <<================= -->

