@extends('layouts.layout')

@section('title')
	Administration - User &amp; File Statistics
@stop

@section('content')
{{--	<hr>
	<p class="rtecenter"><a href="/admin/download/stats">Click here to download a CSV file with this statistic information.</a></p>
	<hr> --}}
	<div style="max-width:400px;margin:0 auto;">
		<p>To view users and files during a specific date range,<br />select the start and end dates:</p>
		<p class="red-note">Note: date range will carry over to other statistic pages.</p>
		<form action="{{ url('admin/stats') }}" method="POST" name="stats-range" class="form-horizontal">
	        {{ csrf_field() }}
			<div class="form-group{{ $errors->has('start') ? ' has-error' : '' }}">
				<label class="control-label col col-sm-4" for="start">Start Date:</label>
				<div class="col col-sm-8">
					<input class="form-control datepicker" name="start" type="text" value="{{ old('start',$start) }}" required>
	                @if ($errors->has('start'))
	                    <span class="help-block">
	                        <strong>{{ $errors->first('start') }}</strong>
	                    </span>
	                @endif
				</div>
			</div>
			<div class="form-group{{ $errors->has('end') ? ' has-error' : '' }}">
				<label class="control-label col col-sm-4" for="end">End Date:</label>
				<div class="col col-sm-8">
					<input class="form-control datepicker" name="end" type="text" value="{{ old('end',$end) }}" required>
	                @if ($errors->has('end'))
	                    <span class="help-block">
	                        <strong>{{ $errors->first('end') }}</strong>
	                    </span>
	                @endif
				</div>
			</div>
	        <div class="form-group">
	            <div class="col-xs-6 rteright">
	                <button type="submit" class="btn btn-default">
	                    View Range
	                </button>
	            </div>
	            <div class="col-xs-6">
	                <a class="btn btn-default" href="/admin/stats">
	                    View All
	                </a>
	            </div>
	        </div>
		</form>
		<div class="clearfix padding-top-25">
			<div class="col col-xs-6">
				<a href="/admin/stats/user/{{ $startraw }}/{{ $endraw }}" class="btn btn-primary btn-block">User Logins</a>
			</div>
			<div class="col col-xs-6">
				<a href="/admin/stats/document/{{ $startraw }}/{{ $endraw }}" class="btn btn-primary btn-block">Document Downloads</a>
			</div>
		</div>
	</div>
	<hr>
	<div class="row">
		<div class="col col-sm-6 padding-25">
			<h3>User Totals</h3>
			<p>Total number of users.</p>
			@include('parts.stattable',['data'=>'users','col1'=>'User Type','col2'=>'User Count'])
		</div>
		<div class="col col-sm-6 padding-25">
			<h3>User Logins</h3>
			<p>Total number of user logins for time period.</p>
			@include('parts.stattable',['data'=>'userlogin','col1'=>'User Type','col2'=>'Logins'])
		</div>
	</div>
	<div class="row">
		<div class="col col-sm-6 padding-25">
			<h3>Document Totals</h3>
			<p>Total number of files.</p>
			@include('parts.stattable',['data'=>'documents','col1'=>'Category','col2'=>'File Count'])
		</div>
		<div class="col col-sm-6 padding-25">
			<h3>Document Downloads</h3>
			<p>Total number of files downloaded during time period.</p>
			@include('parts.stattable',['data'=>'documentdownload','col1'=>'Category','col2'=>'Downloads Count'])
		</div>
	</div>
@stop