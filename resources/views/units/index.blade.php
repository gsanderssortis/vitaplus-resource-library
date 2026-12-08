
@extends('layouts.layout')

@section('title')
	Vita Plus Resource Library Units
@stop

@section('content')

	<div class="row">
	@foreach($units as $cnt=>$unit)
		<div class="col col-sm-4 col-xs-6 box">
			<div class="box-container">
				<div class="box-content rtecenter">
					<p><a href="/units/{{ $unit->id }}"><img src="/images/icons/units/{{ $unit->icon }}" class="img-responsive icon"></a></p>
					<h2><a href="/units/{{ $unit->id }}">{{ $unit->name }}</a></h2>
				</div>
			</div>
		</div>
		@if(($cnt%2) == 0 && !$loop->first)
			<div class="clearfix visible-sm"></div>
		@endif
		@if(!(($cnt%2) == 0) && !$loop->first)
			<div class="clearfix visible-xs"></div>
		@endif
	@endforeach
	</div>
@stop