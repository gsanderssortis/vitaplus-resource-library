<!DOCTYPE html>
<html lang="en">
    <head>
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
<!-- 	    <div id="background-image" class="visible-xs"></div> -->
	    <div class="single-page-wrapper">
		    <div class="single-wrapper">
			    <div class="single-container">
				    <div class="single-logo"><a href="/"><img class="img-responsive" src="/images/logo.png" alt="Vita Plus"></a></div>
				    <div class="single-content">
						<h1>Resource Library</h1>
						<h2 class="rtecenter">@yield('title')</h2>
						@if(Session::has('message')) <div class="alert alert-info"> {{Session::get('message')}} </div> @endif
						@yield('content')
				    </div>
				    <p class="copyright single">By using the Vita Plus Resource Library (“Library”), you agree to these terms and conditions of use. Library content is available only to authorized users approved by Vita Plus. Vita Plus grants authorized users a non-sub-licensable and non-exclusive license to use and reproduce Library content authored by Vita Plus that is designated as "Marketing" content. All other Library content may be used only (a) for personal use, (b) for research, teaching, scholarship, or other fair use purposes (information about fair use is available on the U.S. Copyright Office website at https://www.copyright.gov/fair-use/more-info.html), or (c) with permission of all copyright owners.</p>
				    <p class="copyright single">&copy; Vita Plus Corporation 2018. All right reserved.</p>
			    </div>
		    </div>
	    </div>
	    
	    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
	    <script src="{{ asset('js/theme.js') }}" type="text/javascript"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
		@yield('footer')
    </body>
</html>
