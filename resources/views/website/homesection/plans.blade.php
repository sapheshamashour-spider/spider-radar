
  <!-- ===============>> Pricing section start here <<================= -->


  <section class="learn-section">

    <div class="learn-grid " >
        @foreach ($plans as $plan)

        <div class="learn-card">
            <h3 style="color:{{ $plan->color }}">{{ $plan->{'title_' . $locale} }} <span>({{ $plan->{'subtitle_' . $locale} }})</span></h3>
            <p>{{ $plan->{'des_' . $locale} }}</p>
            <a href="{{route('learnings.front')}}" style="color:{{ $plan->color }}" >  {{ __('menu.start_learning') }} →</a>
        </div>
        @endforeach


    </div>

</section>
