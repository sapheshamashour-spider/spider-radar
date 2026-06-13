<!DOCTYPE html>
<html lang="en">


    <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <!-- Twitter meta-->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:site" content="@pratikborsadiya">
    <meta property="twitter:creator" content="@pratikborsadiya">
    <!-- Open Graph Meta-->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Vali Admin">
    <meta property="og:title" content="Vali Admin - Free Bootstrap 5 Dashboard Template">
    <meta property="og:url" content="http://pratikborsadiya.in/vali-admin">
    <meta property="og:image" content="http://pratikborsadiya.in/blog/vali-admin/hero-social.png">
    <meta property="og:description" content="Vali is a responsive and free dashboard theme/template built with Bootstrap 5, SASS and PUG.js.">
    <title> Dashboard </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.1.0/css/countrySelect.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-colorpicker/2.3.6/css/bootstrap-colorpicker.css"/>
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="{{ url('/') }}/design/adminpanel/css/main.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    @stack('styles')
<style>
    .hide-flag .selected-flag .flag {
    display: none !important;
}
.country-select .country-list .country {
    padding: 5px 10px;
    color: #000;
}
</style>
  </head>
  <body class="app sidebar-mini">
    <!--navbar--->
    @include('admin.layouts.nav')
    <!--content-->
    <section class="content">

      @yield('content')

      @include('admin.layouts.massage.success')

    </section>
    <!-- Sidebar menu-->
    @include('admin.layouts.sidebar')

    @yield('js')

        <!-- Essential javascripts for application to work-->
    <script src="{{ url('/') }}/design/adminpanel/js/jquery-3.7.0.min.js"></script>
    <script src="{{ url('/') }}/design/adminpanel/js/bootstrap.min.js"></script>
    <script src="{{ url('/') }}/design/adminpanel/js/main.js"></script>
    <!-- Page specific javascripts-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.1.0/js/countrySelect.min.js"></script>
    <script>
      // Enable all alerts on the page
      const alertList = document.querySelectorAll('.alert');
      const alerts = [...alertList].map(element => new bootstrap.Alert(element));

      // Enable all popovers on the page
      const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
      const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));

      // Enable all tooltips on the page
      const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
      const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    </script>
    <!-- Google analytics script-->
    <script type="text/javascript">
      if(document.location.hostname == 'pratikborsadiya.in') {
      	(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
      	(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
      	m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
      	})(window,document,'script','//www.google-analytics.com/analytics.js','ga');
      	ga('create', 'UA-72504830-1', 'auto');
      	ga('send', 'pageview');
      }
    </script>


<script type="text/javascript">
$("select").select2();</script>

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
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
        countryInput.attr("placeholder", "All Country");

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





<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-colorpicker/2.3.6/js/bootstrap-colorpicker.js"></script>
    <script type="text/javascript">
     $('#color').colorpicker({
        format: 'rgba'
    }).on('changeColor', function(e) {
        let color = e.color.toString();

        // يحط القيمة في الانبوت
        $('input[name="color"]').val(color);

        // يغير لون المربع الصغير
        $('#color i').css('background-color', color);
    });

    // لو فيه قيمة قديمة (edit)
    let initialColor = $('input[name="color"]').val();
    if(initialColor){
        $('#color i').css('background-color', initialColor);
    }
    </script>
</body>
</html>
