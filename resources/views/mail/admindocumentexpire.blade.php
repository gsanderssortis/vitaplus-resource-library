@extends('layouts.mail')

@section('title')
	{{ $title }}
@stop

@section('content')
	<p>File expiration author list.</p>
	<p>The following authors have expired files in the Vita Plus Resource Library:</p>
	@foreach($users as $user)
		<p>&nbsp;</p>
		<div><b>{{$user->email}}</b> ({{$user->documents->where('expired',1)->count()}})</div>
		<div style="margin-left:35px"><table width="100%">
			@foreach($user->documents->where('expired',1)->take(10) as $document)
				<tr><td>{{$document->title}}</td><td align="right">{{date('m/d/Y',$document->upload_date)}}</td></tr>
			@endforeach
			</table>
			@if($user->documents->where('expired',1)->count()>10)
			<p><b>This author has 10 or more expired files</b></p>
			@endif
		</div>
	@endforeach
@stop

@section('buttontext')
	Click here to log in
@stop