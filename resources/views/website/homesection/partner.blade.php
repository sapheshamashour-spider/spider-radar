
<!-- ===============>> partner section start here <<================= -->
  <div class="partner partner--gradient">
    <div class="container">
      <div class="partner__wrapper">
        <div class="partner__slider swiper">
          <div class="swiper-wrapper">
            @foreach ($partners as $partner )

            <div class="swiper-slide">
              <div class="partner__item">
                <div class="partner__item-inner">
                  <img src="{{ asset('public/storage/' . $partner->image) }}" alt="partner logo">
                </div>
              </div>
            </div>
            @endforeach

          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- ===============>> partner section end here <<================= -->
