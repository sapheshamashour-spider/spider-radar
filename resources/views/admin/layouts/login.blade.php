
<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>

	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="author" content="SemiColonWeb" />

	<!-- Stylesheets
      ============================================= -->
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="{{ url('/') }}/design/adminpanel/css/main.css">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	<!-- Document Title
	============================================= -->
	<title>Login</title>

</head>

<body class="stretched">

	<!-- Document Wrapper
	============================================= -->
	<div id="wrapper" class="clearfix">
            @yield('content')
		<!-- Content
		============================================= -->
		<!-- #content end -->

	</div><!-- #wrapper end -->

	<!-- Go To Top
	============================================= -->
	<div id="gotoTop" class="icon-angle-up"></div>

	<!-- JavaScripts
	============================================= -->
    <script src="{{ url('/') }}/design/adminpanel/js/jquery-3.3.1.min.js"></script>
    <script src="{{ url('/') }}/design/adminpanel/js/popper.min.js"></script>
    <script src="{{ url('/') }}/design/adminpanel/js/bootstrap.min.js"></script>
    <script src="{{ url('/') }}/design/adminpanel/js/main.js"></script>
    <!-- The javascript plugin to display page loading on top-->
    <script src="js/plugins/pace.min.js"></script>
    <script type="text/javascript">
      // Login Page Flipbox control
      $('.login-content [data-toggle="flip"]').click(function() {
      	$('.login-box').toggleClass('flipped');
      	return false;
      });
    </script>

</body>
</html>

