@extends('layouts.layout')

@section('title')
	Vita Plus Contact Info
@stop

@section('content')
	<div class="row">
<!--
		<div class="col col-sm-4 col-sm-push-8">
		    <p><a href="storage/contact.pdf" target="_blank">Click here for our contact list.</a></p>
		</div>
-->
		<div class="col col-sm-12">
			@unless (empty($help))
				<p><strong>Resource Library Help</strong></p>
				<p class="indent">
					@foreach($help as $item)
						{!!$item!!}<br>
					@endforeach
				</p>
			@endunless
			<p><strong>Vita Plus Corporation</strong></p>
			@unless (empty($phone))
				<p class="indent">
					@foreach($phone as $item)
						{{$item}}<br>
					@endforeach
				</p>
			@endunless
			@unless (empty($mailingaddress))
				<p><strong>Madison Office Mailing Address</strong></p>
				<p class="indent">
					@foreach($mailingaddress as $item)
						{{$item}}<br>
					@endforeach
				</p>
			@endunless
			@unless (empty($address))
				<p><strong>Madison Office Physical Address</strong></p>
				<p class="indent">
					@foreach($address as $item)
						{{$item}}<br>
					@endforeach
				</p>
			@endunless
		</div>
	</div>
@stop
