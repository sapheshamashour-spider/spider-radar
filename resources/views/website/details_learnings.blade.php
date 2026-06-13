@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')


  <!-- ===============>> Pricing section start here <<================= -->
  <section class="pricing padding-top padding-bottom">

    <div class="container">
      <div class="pricing__wrapper">
        <div class="row g-4 align-items-center">

@foreach ($learnings as $learn)

    <div class="col-md-6 col-lg-3">
    <div class="pricing__item plan-card"
         data-id="{{ $learn->category->id }}"
         data-title="{{ $learn->category->{'title_' . $locale} }}"
         data-subtitle="{{ $learn->category->{'subtitle_' . $locale} }}"
         data-color="{{ $learn->category->color }}"
         data-lesson="{{ $learn->lesson }}"
         data-icon="{{ asset('public/storage/' . $learn->category->icon) }}">

      <div class="pricing__item-inner"
           style="background: linear-gradient(rgba(255,255,255,0.1), rgba(255,255,255,0.15)), {{ $learn->category->color }};">

        <div class="pricing__item-content text-center">
          <img style="height:50px" src="{{ asset('public/storage/' . $learn->category->icon) }}">
          <h6 class="mb-15">{{ $learn->category->{'title_' . $locale} }}</h6>
          <p>{{ $learn->category->{'subtitle_' . $locale} }}</p>


        </div>

      </div>
    </div>
  </div>
@endforeach
        </div>
      </div>
    </div>
    <div class="pricing__shape">
      <span class="pricing__shape-item pricing__shape-item--1"> <span></span> </span>
      <span class="pricing__shape-item pricing__shape-item--2"> <img src="{{ url('/') }}/design/website/images/icon/1.png" alt="shape-icon">
      </span>
    </div>
  </section>
  <!-- ===============>> Pricing section start here <<================= -->


  <!-- ===============>> progress section start here <<================= -->
  <section class="pricing">

        <div class="container">

            <div class="col-md-12">
                <div class="pricing__item">
                    <div class="pricing__item-content">
                    {{-- <div class="progress-card"> --}}

                        <h5  class="title"> {{ __('menu.your_progress_in') }} <span id="plan-title"> </span></h5>

                        <div class="stats">

                            <div class="stat">
                            <div class="icon blue">📘</div>
                            <div>
                                <h4 id="plan-lesson"></h4>
                                <p> {{ __('menu.available_lessons') }}</p>
                            </div>
                            </div>

                        </div>
                        <p class="progress-text"> {{ __('menu.your_progress_in') }}</p>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width:0%"></div>
                        </div>
                        {{-- <div class="progress-count">0/2</div> --}}
                        {{-- </div> --}}
                    </div>
                </div>
            </div>


        </div>
  </section>


    <!-- ===============>> Lesson section start here <<================= -->
  <section class="pricing padding-top padding-bottom">
        <div class="container">
                        <div class="row" id="lessons-container"></div>

        </div>
  </section>
  <!-- ===============>> Pricing section start here <<================= -->
  <script>
    let locale = "{{ app()->getLocale() }}";
</script>

<script>
    let trans = {
        lesson: "{{ __('menu.lesson') }}",
        start_lesson: "{{ __('menu.start_lesson') }}",
        video: "{{ __('menu.video') }}",
        articles: "{{ __('menu.articles') }}",
        min: "{{ __('menu.min') }}",

        quiz_score: "{{ __('menu.quiz_score') }}"
    };
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const cards = document.querySelectorAll('.plan-card');
    const title = document.getElementById('plan-title');
    const lessonCount = document.getElementById('plan-lesson');
    const lessonsContainer = document.getElementById('lessons-container');

    cards.forEach(card => {
        card.addEventListener('click', function () {

            // ===== بيانات الكارد =====
            let planTitle = this.dataset.title;
            let planColor = this.dataset.color;
            let planLesson = this.dataset.lesson;
            let categoryId = this.dataset.id;

            // ===== تحديث العنوان =====
            title.innerText = planTitle;
            title.style.color = planColor;
            lessonCount.innerText = planLesson;

            lessonCount.style.color = planColor;

            // ===== عدد الدروس =====
            lessonCount.innerText = planLesson;

            // ===== AJAX =====
            fetch("{{ url('get-lessons') }}/" + categoryId)
            .then(res => res.json())
            .then(data => {

                lessonsContainer.innerHTML = '';

                if(data.length === 0){
                    lessonsContainer.innerHTML = '<p style="color:#fff">No lessons found</p>';
                    return;
                }

                data.forEach(lesson => {
                    lessonsContainer.innerHTML += `
                    <div class="col-md-6">
                        <div class="">

                            <span class="lesson-badge" style="color:${planColor}">
                                                ${trans.lesson} ${lesson.lesson}
                                            </span>
                            <h5 class="lesson-title">${lesson['title_' + locale]}</h5>
                            <p class="lesson-desc">
                                ${lesson['des_' + locale] ?? ''}
                            </p>

                            <div class="lesson-meta">
                                <span>▶ ${trans.video} </span>
                                <span>📄 ${trans.articles} </span>
                                <span>⏱ ${lesson.video_time ?? 15} ${trans.min}</span>
                            </div>

                            <div class="quiz-score">
                              ${trans.quiz_score} : <span>%</span>
                            </div>

                            <a href="#" class="lesson-btn">
                               ${trans.start_lesson}  →
                            </a>

                        </div>
                    </div>
                `;

                });

            })
            .catch(err => {
                console.log(err);
            });

        });
    });

    // أول واحدة تتحدد تلقائي
    if(cards.length > 0){
        cards[0].click();
    }

});
</script>
@endsection
