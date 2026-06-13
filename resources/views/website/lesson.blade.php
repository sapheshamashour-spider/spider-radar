@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')

@php
    $videoId = null;

    if (strpos($lesson->video_url, 'watch?v=') !== false) {
        parse_str(parse_url($lesson->video_url, PHP_URL_QUERY), $query);
        $videoId = $query['v'] ?? null;
    }
@endphp
  <!-- ===============>> progress section start here <<================= -->
<section class="lesson">
     <div class="container">

        <div class="col-md-12">

            <div class="tabs-wrapper">
                <div class="tabs">
                    <button class="tab active" data-tab="video">
                        ▶ {{ __('menu.video') }}  
                    </button>

                    <button class="tab" data-tab="article">
                        📝  {{ __('menu.article') }}  
                    </button>
                </div>
            </div>
            
            <div class="tab-content active" id="video">
                <div class="video-wrapper">

                    @if($videoId)
                    <div class="video-container">
                        <iframe
                            src="https://www.youtube.com/embed/{{ $videoId }}"
                            allowfullscreen>
                        </iframe>
                    </div>
                    @endif
                </div>
            </div>
            <div class="tab-content" id="article">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 p-md-5">
                            <p>{{ $lesson->{'article_' . $locale} }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    const tabs = document.querySelectorAll(".tab");
    const contents = document.querySelectorAll(".tab-content");

    tabs.forEach(tab => {
        tab.addEventListener("click", () => {

            tabs.forEach(btn => btn.classList.remove("active"));
            contents.forEach(c => c.classList.remove("active"));

            tab.classList.add("active");
            document.getElementById(tab.dataset.tab).classList.add("active");
        });
    });
</script>
@endsection
