@extends('layouts.layout')

@section('title')
	Administration - Approve Users
@stop

@section('content')
	<p class="rteright"><i class="fa fa-circle"></i> Renewal</p>
	<div class="row document title">
			<div class="col col-sm-2 col-xs-6">Name</div>
			<div class="col col-sm-3 col-xs-6">Company/Farm</div>
			<div class="clearfix visible-xs"></div>
			<div class="col col-sm-7 hidden-xs">
				<div class="row">
					<div class="row-same-height row-full-height">
						<div class="col col-xs-6 col-xs-height col-full-height col-middle no-vertical-padding">Approve?</div>
						<div class="col col-xs-6 col-xs-height col-full-height col-middle last no-vertical-padding">Choose Role</div>
					</div>
				</div>
			</div>
	</div>
	<form name="approveuser" method="POST" action="{{ url('/admin/approve') }}">
		@foreach($users as $strip=>$user)
		    {{ method_field('PATCH') }}
	        {{ csrf_field() }}
			<div class="row document @if($strip%2) odd @else even @endif">
				<div class="col col-sm-2 col-xs-6">@if(!is_null($user->notified_date)) <i class="fa fa-circle"></i> @endif {{ $user->lname }}, {{ $user->fname }}</div>
				<div class="col col-sm-3 col-xs-6">
					{{ $user->company }}
	                @if($user->user_type=='Prod')
	                	<div>Relationship with Vita Plus: <strong>{{ $user->answer1 }}</strong></div>
	                @endif
	                @if($user->user_type=='Ind')
	                	<div>My Vita Plus consultant and/or dealer is: <strong>{{ $user->answer2 }}</strong></div>
	                @endif
				</div>
				<div class="clearfix visible-xs"></div>
				<div class="visible-xs grey-border"></div>
				<div class="col col-sm-7 no-border last">
					<div class="row">
						<div class="row-same-height row-full-height">
							<div class="col col-xs-6 col-xs-height col-full-height col-top">
								<label class="inline" for="approve{{ $user->id }}"><input type="radio" class="inline form-control" name="approve{{ $user->id }}" value="yes" checked="checked">Yes</label>
								<label class="inline" for="approve{{ $user->id }}"><input type="radio" class="inline form-control" name="approve{{ $user->id }}" value="no">No</label>
								<label class="inline" for="approve{{ $user->id }}"><input type="radio" class="inline form-control" name="approve{{ $user->id }}" value="later">Later</label>
							</div>
							<div class="col col-xs-6 col-xs-height col-full-height col-top last">
				                <select id="user_type" class="form-control" name="user_type{{ $user->id }}">
				                	<option value="Admin" @if($user->user_type=='Admin') selected="selected" @endif>Administrator</option>
				                	<option value="Employ" @if($user->user_type=='Employ') selected="selected" @endif>Employee</option>
				                    <option value="Dealer" @if($user->user_type=='Dealer') selected="selected" @endif>Dealer</option>
				                    <option value="Prod" @if($user->user_type=='Prod') selected="selected" @endif>Producer</option>
				                    <option value="Ind" @if($user->user_type=='Ind') selected="selected" @endif>Industry</option>
				                </select>
							</div>
						</div>
					</div>
				</div>
			</div>
		@endforeach
		<p>&nbsp;</p>
        <div class="form-group">
            <div class="col-sm-12 rteright">
                <button type="submit" class="btn btn-primary">
                    Save Responses
                </button>
            </div>
        </div>
	</form>
@stop