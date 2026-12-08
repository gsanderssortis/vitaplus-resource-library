@extends('layouts.layout')

@section('title')
	Administration - {{ $user_type }} Users
@stop

@section('content')
	<div class="row document title">
		<div class="col col-sm-2 col-xs-4">Last<br>Name</div>
		<div class="col col-sm-2 col-xs-3">First<br>Name</div>
		<div class="col col-sm-3 col-xs-5">Company<br>Farm</div>
		<div class="col col-sm-5 hidden-xs">E-mail<br>Address</div>
	</div>
	@foreach($users as $strip=>$user)
		<div class="row document @if($strip%2) odd @else even @endif">
			<div class="col col-sm-2 col-xs-4"><a href="/user/single/{{ $user->id }}">{{ $user->lname }}</a></div>
			<div class="col col-sm-2 col-xs-3"><a href="/user/single/{{ $user->id }}">{{ $user->fname }}</a></div>
			<div class="col col-sm-3 col-xs-5">{{ $user->company }}</div>
			<div class="clearfix visible-xs"></div>
			<div class="visible-xs grey-border"></div>
			<div class="col col-sm-5 last">{{ $user->email }}</div>
		</div>
	@endforeach
	<p>&nbsp;</p>
	<hr>
    <div class="row">
	    <div class="col col-sm-3 mobile-padding">
		    <a href="/user/list/employ" class="btn btn-primary btn-block">Employee List</a>
	    </div>
	    <div class="col col-sm-3 mobile-padding">
		    <a href="/user/list/dealer" class="btn btn-primary btn-block">Dealer List</a>
	    </div>
	    <div class="col col-sm-3 mobile-padding">
		    <a href="/user/list/prod" class="btn btn-primary btn-block">Producer List</a>
	    </div>
	    <div class="col col-sm-3 mobile-padding">
		    <a href="/user/list/ind" class="btn btn-primary btn-block">Industry List</a>
	    </div>
    </div>
@stop