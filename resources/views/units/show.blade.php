
@extends('layouts.layout')

@section('title')
	<img src="/images/icons/units/{{ $unit->icon }}" class="img-responsive icon title-icon"> Vita Plus Resource Library - {{ $unit->name }}
@stop

@section('content')
	<h2 class="rteright"><a href="/units"><i class="fa fa-chevron-circle-left"></i> Back To Units</a></h2>
	<p>&nbsp;</p>
	
	<div class="row">
		<div class="col col-md-3 col-xs-6 box">
			<div class="box-container">
				<div class="box-content rtecenter">
					<p><a href="/units/{{ $unit->id }}/documents"><i class="fa fa-file-text-o large-icon blue-text"></i></a></p>
					<h2><a href="/units/{{ $unit->id }}/documents">Documents</a></h2>
				</div>
			</div>
		</div>
		<div class="col col-md-3 col-xs-6 box">
			<div class="box-container">
				<div class="box-content rtecenter">
					<p><i class="fa fa-video-camera large-icon blue-text"></i></p>
					<h2>Videos</h2>
				</div>
			</div>
		</div>
		<div class="col col-md-3 col-xs-6 box">
			<div class="box-container">
				<div class="box-content rtecenter">
					<p><i class="fa fa-desktop large-icon blue-text"></i></p>
					<h2>Webinars</h2>
				</div>
			</div>
		</div>
		<div class="col col-md-3 col-xs-6 box">
			<div class="box-container">
				<div class="box-content rtecenter">
					<p><i class="large-icon fa fa-calendar blue-text"></i></p>
					<h2>Event<br>Presentations</h2>
				</div>
			</div>
		</div>
	</div>
	
@stop