@extends('layouts.layout')

@section('title')
	Administration - Look Up User
@stop

@section('content')
    <form class="form-horizontal" role="form" method="POST" action="{{ url('/user/lookup') }}">
        {{ csrf_field() }}

        <div class="form-group">
            <label for="user_type" class="col col-sm-3 col-sm-offset-3 control-label">Pick User Type</label>
            <div class="col col-sm-3">
                <select id="user_type" class="form-control" name="user_type" onchange="if(this.value!='') { this.form.submit() }">
                	<option value="">Please select...</option>
                	<option value="Admin" @if(!empty($user_type) && $user_type=='Admin') selected @endif>Administrator</option>
                	<option value="Employ" @if(!empty($user_type) && $user_type=='Employ') selected @endif>Employee</option>
                    <option value="Dealer" @if(!empty($user_type) && $user_type=='Dealer') selected @endif>Dealer</option>
{{--                    <option value="Prod" @if(!empty($user_type) && $user_type=='Prod') selected @endif>Producer</option>
                    <option value="Ind" @if(!empty($user_type) && $user_type=='Ind') selected @endif>Industry</option> --}}
                </select>
                <p class="red-note">Select first to view a list of user names.</p>
			</div>
        </div>
        <div class="form-group">
            <label for="user_type" class="col col-sm-3 col-sm-offset-3 control-label">Pick User Name</label>
            <div class="col col-sm-3">
                <select id="uid" class="form-control" name="uid" onchange="if(this.value!='') { this.form.submit() }">
                	<option value="">Please select...</option>
                	@if(!empty($users))
                		@foreach($users as $item)
                			<option value="{{ $item->id }}">{{ $item->lname }}, {{ $item->fname }}</option>
                		@endforeach
                	@endif
                </select>
			</div>
        </div>
    </form>
    @if(!empty($user))
    	<p>&nbsp;</p>
    	<hr>
    	@include('parts.profile')
    @endif
    
	<p>&nbsp;</p>
    <div class="row">
	    <div class="col col-sm-3 col-sm-offset-3 col-spacing">
		    <a href="/user/list/employ" class="btn btn-primary btn-block">Employee List</a>
	    </div>
	    <div class="col col-sm-3 col-spacing">
		    <a href="/user/list/dealer" class="btn btn-primary btn-block">Dealer List</a>
	    </div>
	    {{--
	    <div class="col col-sm-3 mobile-padding">
		    <a href="/user/list/prod" class="btn btn-primary btn-block">Producer List</a>
	    </div>
	    <div class="col col-sm-3 mobile-padding">
		    <a href="/user/list/ind" class="btn btn-primary btn-block">Industry List</a>
	    </div>
	    --}}
    </div>
@stop