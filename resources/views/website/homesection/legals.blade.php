<section class="legal-section">

<div class="legal-box">

    <!-- Header -->
    <div class="legal-header">

        <div class="icon-box">
            ⚠️
        </div>

        <div>
            <h2>{{ setting('legal_title') }}</h2>
            <small>  {{ __('menu.very_important') }}</small>
        </div>

    </div>


    <!-- Description -->
    <p class="legal-desc">
        {{ setting('legal_desc') }}
    </p>


    <!-- Two Columns -->
    <div class="legal-grid">

        <!-- Left -->
        <div class="legal-card">

            <h4>   {{ __('menu.represent') }}</h4>

            @foreach(\App\Models\LegalItem::where('side','left')->get() as $item)

                <p>✖ {{ pointTitle($item) }}</p>

            @endforeach

        </div>


        <!-- Right -->
        <div class="legal-card">

            <h4>    {{ __('menu.company_also') }}</h4>

            @foreach(\App\Models\LegalItem::where('side','right')->get() as $item)

                <p>✖ {{ pointTitle($item) }}</p>

            @endforeach

        </div>

    </div>


    <!-- Warning -->
    <div class="warning-box">
        ⚠ {{ setting('legal_warning') }}
    </div>


    <!-- Goal -->
    <div class="goal-box">

        <h4>    {{ __('menu.goal') }}</h4>

        <p>{{ setting('legal_goal') }}</p>

    </div>

</div>

</section>
