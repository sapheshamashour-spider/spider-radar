
  <!-- ===============>> Service section start here <<================= -->
  <section class="service padding-bottom">
    <div class="section-header section-header--max50">
      <h2 class="mb-10 mt-minus-5"><span> {{ __('menu.services') }}</span> {{ __('menu.we_offer') }}</h2>
      <p>{{ __('menu.des_services') }}</p>
    </div>
    <div class="container">
      <div class="service__wrapper">
        <div class="row g-4 align-items-center">
            @foreach ($services as $service )
                <div class="col-sm-6 col-md-6 col-lg-4">
                    <div class="service__item service__item--style1" data-aos="fade-up" data-aos-duration="800">
                    <div class="service__item-inner text-center">
                        <div class="service__item-thumb mb-30">
                        <img  src="{{ asset('public/storage/' . $service->icon) }}" alt="service-icon">
                        </div>
                        <div class="service__item-content">
                        <h5> <a class="stretched-link" >  {{ $service->{'title_' . $locale} }}</a> </h5>
                        <p class="mb-0">  {{ $service->{'description_' . $locale} }}</p>
                        </div>
                    </div>
                    </div>
                </div>
            @endforeach
        </div>
      </div>
    </div>
  </section>
  <!-- ===============>> Service section start here <<================= -->

