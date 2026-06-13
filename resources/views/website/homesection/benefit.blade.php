
  <!-- ===============>> feature section start here <<================= -->
  <section class="feature feature--style1 padding-bottom padding-top bg-color">
    <div class="container">
      <div class="feature__wrapper">
        <div class="row g-5 align-items-center justify-content-between">
          <div class="col-md-6 col-lg-5">
            <div class="feature__content" data-aos="fade-right" data-aos-duration="800">
              <div class="feature__content-inner">
                <div class="section-header">
                  <h2 class="mb-10 mt-minus-5"> <span>{{ __('menu.spider') }} </span>{{ __('menu.we_offer') }}</h2>
                  <p class="mb-0">{{ __('menu.des_benefit') }}  </p>
                </div>
                <div class="feature__nav">
                  <div class="nav nav--feature flex-column nav-pills" id="feat-pills-tab" role="tablist"aria-orientation="vertical">
                    @foreach ($benefits as $benefit)
                        <button  class="nav-link {{ $benefit->is_active ? 'active' : '' }}"id="tab-{{ $benefit->id }}" data-bs-toggle="pill" data-bs-target="#content-{{ $benefit->id }}"type="button">
                            <h6>{{ $benefit->{'title_' . $locale} }}</h6>
                        </button>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-6">
            <div class="feature__thumb pt-5 pt-md-0" data-aos="fade-left" data-aos-duration="800">
              <div class="feature__thumb-inner">
                <div class="tab-content" id="feat-pills-tabContent">
                 @foreach ($benefits as $benefit)
                    <div class="tab-pane fade {{ $benefit->is_active ? 'show active' : '' }}" id="content-{{ $benefit->id }}">
                        <img src="{{ asset('public/storage/' . $benefit->image) }}">
                        <div class="floating-content__top-right floating-content__top-right--style2" data-aos="fade-left" data-aos-duration="1000">
                            <div class="floating-content__item floating-content__item--style2 text-center">
                                <p  class="style2" style="color:blue; font-size:30px">{{ $benefit->rate }}</p>
                                <p class="style2">{{ $benefit->{'rate_text_' . $locale} }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="feature__shape">
      <span class="feature__shape-item feature__shape-item--1"><img src="{{ url('/') }}/design/website/images/feature/shape/1.png"
          alt="shape-icon"></span>
      <span class="feature__shape-item feature__shape-item--2"> <span></span> </span>
    </div>
  </section>
  <!-- ===============>> feature section end here <<================= -->




