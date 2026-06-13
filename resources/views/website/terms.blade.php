@extends('website.layouts.app')
    @php
        $locale = app()->getLocale();
    @endphp

@section('content')
  <section class="padding-bottom padding-top">

<div class="terms-container">

            <h3  class="title"> {{ __('menu.terms_conditions') }}</h3>

    @foreach ($terms as $term)

    <div class="section">
        <h3>{{$term->order}}.  {{ $term->{'title_' . $locale} }}</h3>
        <p>
           {!! $term->{'content_' . $locale} !!}
        </p>
    </div>
    @endforeach


</div>

  </section>
@endsection
