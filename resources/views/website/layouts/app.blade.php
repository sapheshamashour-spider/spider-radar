<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <title> Spider</title>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Sites meta Data -->
  <meta name="application-name"
    content="Bitrader - Professional Multipurpose HTML Template for Your Crypto, Forex, Stocks & Day Trading Business">
  <meta name="author" content="Youssef alnagar">
  <meta name="keywords" content="Bitrader, Crypto, Forex, and Stocks Trading Business">
  <meta name="description"
    content="Experience the power of Bitrader, the ultimate HTML template designed to transform your trading business. With its sleek design and advanced features, Bitrader empowers you to showcase your expertise, engage clients, and dominate the markets. Elevate your online presence and unlock new trading possibilities with Bitrader.">

  <!-- OG meta data -->
  <meta property="og:title"
    content="Bitrader - Professional Multipurpose HTML Template for Your Crypto, Forex, Stocks & Day Trading Business">
  <meta property="og:site_name" content=Spider>
  {{-- <meta property="og:url" content="https://thetork.com/demos/html/bitrader/"> --}}
  <meta property="og:description"
    content="Welcome to Bitrader, the game-changing HTML template meticulously crafted to revolutionize your trading business. With its sleek and modern design, Bitrader provides a cutting-edge platform to showcase your expertise, attract clients, and stay ahead in the competitive trading markets.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="{{ url('/') }}/design/website/images/og.png">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.1.0/css/countrySelect.min.css">


  <link rel="shortcut icon" href="{{ url('/') }}/design/website/images/favicon.png" type="image/x-icon">

  <link rel="stylesheet" href="{{ url('/') }}/design/website/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{ url('/') }}/design/website/css/aos.css">
  <link rel="stylesheet" href="{{ url('/') }}/design/website/css/all.min.css">

  <link rel="stylesheet" href="{{ url('/') }}/design/website/css/swiper-bundle.min.css">



  <!-- main css for template -->
  <link rel="stylesheet" href="{{ url('/') }}/design/website/css/style.css">
  <link rel="stylesheet" href="{{ url('/') }}/design/website/css/custom.css">




<style>
.whatsapp-float {
    position: fixed;
    right: 20px;
    bottom: 20px;
    width: 60px;
    height: 60px;
    background: #25D366;
    color: white;
    border-radius: 50%;
    text-align: center;
    font-size: 35px;
    line-height: 60px;
    z-index: 9999;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.whatsapp-float:hover {
    background: #1ebe5d;
    transform: scale(1.1);
}
.hide-flag .selected-flag .flag {
    display: none !important;
}
.country-select .country-list .country {
    padding: 5px 10px;
    color: #000;
}
</style>
<script type="text/javascript" class="flasher-js">
(function() {    var rootScript = 'https://cdn.jsdelivr.net/npm/@flasher/flasher@1.3.2/dist/flasher.min.js';    var FLASHER_FLASH_BAG_PLACE_HOLDER = {};    var options = mergeOptions([], FLASHER_FLASH_BAG_PLACE_HOLDER);    function mergeOptions(first, second) {        return {            context: merge(first.context || {}, second.context || {}),            envelopes: merge(first.envelopes || [], second.envelopes || []),            options: merge(first.options || {}, second.options || {}),            scripts: merge(first.scripts || [], second.scripts || []),            styles: merge(first.styles || [], second.styles || []),        };    }    function merge(first, second) {        if (Array.isArray(first) && Array.isArray(second)) {            return first.concat(second).filter(function(item, index, array) {                return array.indexOf(item) === index;            });        }        return Object.assign({}, first, second);    }    function renderOptions(options) {        if(!window.hasOwnProperty('flasher')) {            console.error('Flasher is not loaded');            return;        }        requestAnimationFrame(function () {            window.flasher.render(options);        });    }    function render(options) {        if ('loading' !== document.readyState) {            renderOptions(options);            return;        }        document.addEventListener('DOMContentLoaded', function() {            renderOptions(options);        });    }    if (1 === document.querySelectorAll('script.flasher-js').length) {        document.addEventListener('flasher:render', function (event) {            render(event.detail);        });            }    if (window.hasOwnProperty('flasher') || !rootScript || document.querySelector('script[src="' + rootScript + '"]')) {        render(options);    } else {        var tag = document.createElement('script');        tag.setAttribute('src', rootScript);        tag.setAttribute('type', 'text/javascript');        tag.onload = function () {            render(options);        };        document.head.appendChild(tag);    }})();</script>
</head>


<body  class="{{ app()->getLocale() == 'ar' ? 'rtl-mode' : 'ltr-mode' }}">
    <!-- ===============>> light&dark switch start here <<================= -->

    <!-- ===============>> light&dark switch start here <<================= -->



    @include('website.layouts.navbar')
	@yield('content')
    @include('website.layouts.footer')

  <!-- ===============>> scrollToTop ending here <<================= -->
<a href="{{$whatsapp->url}}" class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

  <!-- vendor plugins -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ url('/') }}/design/website/js/bootstrap.bundle.min.js"></script>
<script src="{{ url('/') }}/design/website/js/all.min.js"></script>
<script src="{{ url('/') }}/design/website/js/swiper-bundle.min.js"></script>
<script src="{{ url('/') }}/design/website/js/aos.js"></script>
<script src="{{ url('/') }}/design/website/js/fslightbox.js"></script>
<script src="{{ url('/') }}/design/website/js/purecounter_vanilla.js"></script>
<script src="{{ url('/') }}/design/website/js/custom.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.0.0/js/countrySelect.min.js"></script>
<script>
$(document).ready(function () {

    let countryInput = $("#country");
    let wrapper = countryInput.parent();
    let value = countryInput.val();

    countryInput.countrySelect({
        preferredCountries: []
    });

    if (!value) {
        countryInput.val('');
        countryInput.attr("placeholder", "{{ __('menu.Choose_Country') }}");

        // 🔥 نخفي العلم بس من غير ما نكسره
        wrapper.addClass("hide-flag");
    } else {
        countryInput.countrySelect("setCountry", value);
        wrapper.removeClass("hide-flag");
    }

    // لما يختار دولة
    countryInput.on("change", function () {
        wrapper.removeClass("hide-flag");
    });

});
</script>

<script>
$(document).ready(function () {
    $("select").select2();

  
  
    $('#hasTradingView').on('change', function () {
        if ($(this).is(':checked')) {
            $('#premiumWrapper').removeClass('d-none');
        } else {
            $('#premiumWrapper').addClass('d-none');
            $('#usernameWrapper').addClass('d-none');

            $('#isPremium').prop('checked', false);
            $('#tradingview_username').val('');
        }
    });

    $('#isPremium').on('change', function () {
        if ($(this).is(':checked')) {
            $('#usernameWrapper').removeClass('d-none');
        } else {
            $('#usernameWrapper').addClass('d-none');
            $('#tradingview_username').val('');
        }
    });
});
</script>



{!! NoCaptcha::renderJs(app()->getLocale()) !!}


</body>

</html>





