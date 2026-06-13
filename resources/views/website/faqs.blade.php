@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')




<section class="faq-section page">


    <h2 class="faq-title">

 {{ __('menu.faq_full') }}

    </h2>

    <div class="faq-wrapper">

        <div class="faq-container">

            @foreach ($faqs as $faq)

            <div class="faq-item">
<!--❓ -->
                <button class="faq-question">
                    <span>{{ $faq->{'title_' . $locale} }}</span>
                    <span class="arrow">⌄</span>
                </button>

                <div class="faq-answer">
                    {{ $faq->{'description_' . $locale} }}
                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach(item => {

        const btn = item.querySelector(".faq-question");

        btn.addEventListener("click", function () {

            // يقفل الباقي
            faqItems.forEach(other => {
                if(other !== item){
                    other.classList.remove("active");
                }
            });

            // يفتح الحالي
            item.classList.toggle("active");

        });

    });

});
</script>

@endsection
