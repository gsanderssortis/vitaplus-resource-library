<!DOCTYPE html>
<html lang="en">
    <head>
		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-7143187-1"></script>
		<script>
		  window.dataLayer = window.dataLayer || [];
		  function gtag(){dataLayer.push(arguments);}
		  gtag('js', new Date());
		
		  gtag('config', 'UA-7143187-1');
		</script>

	    <meta charset="utf-8">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="viewport" content="width=device-width, initial-scale=1"><!-- CSRF Token -->
	    <meta name="csrf-token" content="{{ csrf_token() }}">
	
	    <title>{{ config('app.name', 'Laravel') }}</title><!-- Styles -->

		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" />
	    <link href="{{ asset('css/app.css') }}" rel="stylesheet" type="text/css">
	    <link href="{{ asset('css/theme.css') }}" rel="stylesheet" type="text/css">

		@yield('header')
    </head>
    <body>
	    <form id="logout-form" action="{{ route('logout') }}" method="post" style="display: none;">
	        {{ csrf_field() }}
	    </form>
		<div class="row header no-gutters" id="header-outer"><div class="row-same-height row-full-height">
			<div class="col col-sm-3 col-lg-2 logo col-sm-height col-full-height col-bottom">
				<a href="/"><img class="img-responsive" src="/images/logo.png" alt="{{ config('app.name', 'Laravel') }}"></a>
			</div>
			<div class="col col-sm-9 col-lg-9 header-content col-sm-height col-full-height col-bottom">
				<div class="clearfix">
					<div class="col col-sm-7 col-lg-5 col-lg-offset-7 col-sm-offset-5 rtecenter">
						<div class="row row-spacing">
							<div class="col col-xs-6">
								@if(\Auth::check())
									<a href="/user/profile" class="btn btn-danger btn-block">My Profile</a>
								@else
									<a href="/login" class="btn btn-danger btn-block">Log In</a>
								@endif
							</div>
							<div class="col col-xs-6">
								<a href="/contact" class="btn btn-danger btn-block">Contact Us</a>
							</div>
						</div>
						<div class="row-spacing">
							@include('parts.search')
						</div>
					</div>
				</div>
				<div class="site-title">Resource Library</div>
			</div>
		</div></div>
		<div class="row no-gutters" id="page-title-outer"><div class="row-full-height row-same-height">
			<div class="col col-sm-3 col-lg-2 hidden-xs col-sm-height col-full-height col-middle" style="background:#172548;"></div>
			<div class="col col-sm-9 col-lg-9 col-sm-height col-full-height col-middle">
				<h1 class="page-title">@yield('title')</h1>
			</div>
		</div></div>
		<div class="row no-gutters" id="body-outer"><div class="row-full-height row-same-height" id="body-inner">
			<div class="col col-sm-3 col-lg-2 col-sm-height col-full-height col-top" id="left-col">
				<div class="clearfix">
					<div class="col col-sm-12 col-xs-9">
						@if(!empty($menu))
						    <div class="left-menu">
							    <div class="navbar-collapse collapse">
								    @include('parts.menu')
							    </div>
						    </div>
					    @endif
					</div>
					<div class="col col-xs-3 visible-xs">
					  @if(!empty($menu))
					      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
					        <span class="sr-only">Toggle navigation</span>
					        <span class="icon-bar"></span>
					        <span class="icon-bar"></span>
					        <span class="icon-bar"></span>
					      </button>
				      @endif
					</div>
				</div>
			</div>
			<div class="col col-sm-9 col-lg-9 col-sm-height col-full-height col-top" id="content">
				@if(Session::has('message')) <div class="alert alert-info"> {{Session::get('message')}} </div> @endif
				<div class="content-container">
					@yield('content')
				</div>
			</div>
		</div></div>
		<div class="row no-gutters" id="footer-outer"><div class="row-full-height row-same-height">
			<div class="col col-sm-3 col-lg-2 hidden-xs col-sm-height col-full-height col-middle" style="background:#21335D;"></div>
			<div class="col col-sm-9 col-lg-9 copyright col-sm-height col-full-height col-middle">
				&copy; Vita Plus Corporation {!! Carbon\Carbon::today()->format("Y") !!}. All right reserved.
			</div>
		</div></div>
		<div id="dialog-confirm"></div>


	    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
	    @if(\Auth::check() && \Auth::user()->isAdmin())
		    <script src="{{ asset('js/admin.js') }}" type="text/javascript"></script>
		@endif
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
	    <script src="{{ asset('js/theme.js') }}" type="text/javascript"></script>
		@yield('footer')
    </body>
</html>
