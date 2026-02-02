<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
@include('layouts.head')
<body class="vertical-layout vertical-menu-modern  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="">
	@include('layouts.modal')
	
    <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
		@include('layouts.mainmenu')
	</div>
	
	<div class="app-content content">
		<div class="content-wrapper container-xxl p-0">
			@yield('content')
		</div>
    </div>
	
	<div class="sidenav-overlay"></div>
    <div class="drag-target"></div>
	
	<footer class="footer footer-static footer-light">
        @include('layouts.footer')
	</footer>
	
    <script src="{{ asset('js/app-menu.min.js') }}"> </script>
    <script src="{{ asset('js/app.min.js') }}"> </script>
	<script src="{{ asset('js/datatables.min.js') }}"></script>
    <script src="{{ asset('js/datatables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('js/datatables-rowreorder-wrapper.min.js') }}"></script>
    <script src="{{ asset('js/datatables-rowreorder.min.js') }}"></script>
    <script src="{{ asset('js/responsive.bootstrap5.js') }}"></script>
    <script src="{{ asset('js/swal2.min.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
	
	<script>
        $(window).on('load', function() {
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }
        })
    </script>
</body>
</html>