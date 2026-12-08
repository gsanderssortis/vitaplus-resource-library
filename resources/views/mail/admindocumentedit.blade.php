@extends('layouts.mail')

@section('title')
	{{ $title }}
@stop

@section('content')
	<p>The following documents have flagged by their authors to be edited in the Vita Plus Resource Library:</p>
	@foreach($users as $user)
		@if($user->documents->where('expired',1)->whereIn('id',$edits)->count())
			<p>&nbsp;</p>
			<div><b>{{$user->email}}</b> ({{$user->documents->where('expired',1)->whereIn('id',$edits)->count()}})</div>
			<div style="margin-left:35px"><table width="100%">
				@foreach($user->documents->where('expired',1)->whereIn('id',$edits) as $document)
					<tr><td>{{$document->title}}</td><td align="right">{{date('m/d/Y',$document->upload_date)}}</td></tr>
				@endforeach
				</table>
			</div>
		@endif
	@endforeach
@stop

@section('buttontext')
	Click here to log in
@stop