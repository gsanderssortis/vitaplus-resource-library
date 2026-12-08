@extends('layouts.layout')

@section('title')
	Administration - Document Statistics
@stop

@section('content')
	@if(!empty($start))
		<h2>Showing statistics for {{ $start }} to {{ $end }}</h2>
	@endif
	<div class="row">
		<div class="col col-sm-4 col-spacing">
			<a href="/admin/stats" class="btn btn-primary btn-block">Stats Home</a>
		</div>
		<div class="col col-sm-4 col-spacing">
			<a href="/admin/stats/user/{{ $startraw }}/{{ $endraw }}" class="btn btn-primary btn-block">User Logins</a>
		</div>
		<div class="col col-sm-4 col-spacing">
			<a href="/admin/stats/document/{{ $startraw }}/{{ $endraw }}" class="btn btn-primary btn-block">Document Downloads</a>
		</div>
	</div>
	<div class="hidden-xs">
		<table data-toggle="table" class="table">
			<thead>
				<th>&nbsp;<br>Category</th>
				<th>&nbsp;<br>Title</th>
				<th>Author<br>Date</th>
				<th>&nbsp;<br>Author</th>
				<th>&nbsp;<br>D/L</th>
			</thead>
			<tbody>
		@foreach($documents as $strip=>$document)
			<tr class="@if($strip%2) odd @else even @endif">
				<td>{{ $document->category_id }}{{ ($document->subcategory_id)?'->'.$document->subcategory_id:'' }}{{ ($document->tertiarycategory_id)?'->'.$document->tertiarycategory_id:'' }}</td>
				<td>{{ $document->title }}</td>
				<td>{{ $document->author_date }}</td>
				<td>{{ $document->author_email }}</td>
				<td>{{ $document->total }}</td>
			</tr>
		@endforeach
			</tbody>
		</table>
	</div>
	<div class="visible-xs">
		<div class="row document title visible-xs">
			<div class="col col-xs-6">&nbsp;<br>Category</div>
			<div class="col col-xs-6">Author<br>Date</div>
			<div class="col col-sm-6">&nbsp;<br>Author</div>
			<div class="col col-xs-6">&nbsp;<br>D/L</div>
		</div>
		@foreach($documents as $strip=>$document)
			<div class="row document visible-xs @if($strip%2) odd @else even @endif">
				<div class="col col-xs-12 last">{{ $document->title }}</div>
				<div class="clearfix"></div>
				<div class="grey-border"></div>
				<div class="col col-xs-6">{{ $document->category_id }}{{ ($document->subcategory_id)?'->'.$document->subcategory_id:'' }}{{ ($document->tertiarycategory_id)?'->'.$document->tertiarycategory_id:'' }}</div>
				<div class="col col-xs-6">{{ $document->author_date }}</div>
				<div class="col col-xs-6">{{ $document->author_email }}</div>
				<div class="col col-xs-6 last">{{ $document->total }}</div>
			</div>
		@endforeach
	</div>
	<style>
		table.table {
			width:100%;
		}
		.table thead {
		    border-bottom: 1px solid #355298;
		}
		.table th {
		    font-weight: 700;
		    color: #355298;
		}
		.table tr.odd {
			background: #D5D9FF;
		}
	</style>
@stop