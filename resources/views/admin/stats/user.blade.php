@extends('layouts.layout')

@section('title')
	Administration - User Login Statistics
@stop

@section('content')
	@if(!empty($start))
		<h2>Showing statistics for {{ $start }} to {{ $end }}</h2>
	@endif
	<div class="clearfix padding-bottom-25">
		<div class="col col-sm-4 mobile-padding">
			<a href="/admin/stats" class="btn btn-primary btn-block">Stats Home</a>
		</div>
		<div class="col col-sm-4 mobile-padding">
			<a href="/admin/stats/user/{{ $startraw }}/{{ $endraw }}" class="btn btn-primary btn-block">User Logins</a>
		</div>
		<div class="col col-sm-4 mobile-padding">
			<a href="/admin/stats/document/{{ $startraw }}/{{ $endraw }}" class="btn btn-primary btn-block">Document Downloads</a>
		</div>
	</div>
	<div class="row document title">
		<div class="col col-sm-2 col-xs-4">User<br>Type</div>
		<div class="col col-sm-2 col-xs-4">First<br>Name</div>
		<div class="col col-sm-2 col-xs-4">Last<br>Name</div>
		<div class="clearfix visible-xs"></div>
		<div class="col col-sm-3 col-xs-8">Company<br>Farm</div>
		<div class="col col-sm-2 col-xs-2">Last<br>Login</div>
		<div class="col col-sm-1 col-xs-2">&nbsp;<br>Cnt</div>
	</div>
	@foreach($users as $strip=>$user)
		<div class="row document @if($strip%2) odd @else even @endif">
			<div class="col col-sm-2 col-xs-4">{{ $user->user_type }}</div>
			<div class="col col-sm-2 col-xs-4">{{ $user->fname }}</div>
			<div class="col col-sm-2 col-xs-4">{{ $user->lname }}</div>
			<div class="clearfix visible-xs"></div>
			<div class="grey-border visible-xs"></div>
			<div class="col col-sm-3 col-xs-8">{{ $user->company }}</div>
			<div class="col col-sm-2 col-xs-2">{{ $user->login_date }}</div>
			<div class="col col-sm-1 col-xs-2 last">{{ $user->total }}</div>
		</div>
	@endforeach
@stop