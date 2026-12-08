
@extends('layouts.layout')

@section('title')
	Create New Password
@stop

@section('content')
    <form name="password_form" class="form-horizontal" role="form" method="POST" action="{{ url('/user/password') }}">
	    {{ method_field('PATCH') }}
        {{ csrf_field() }}

        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
            <label for="password" class="col col-sm-5 control-label">New Password</label>

	        <div class="col col-sm-7">
                <input id="password" type="password" class="form-control" name="password">

                @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
	        </div>
        </div>

        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
            <label for="password-confirm" class="col col-sm-5 control-label">Confirm Password</label>

	        <div class="col col-sm-7">
                <input id="password_confirm" type="password" class="form-control" name="password_confirmation">

                @if ($errors->has('password_confirmation'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                    </span>
                @endif
	        </div>
        </div>
        
		<p>&nbsp;</p>
        <div class="form-group">
            <div class="col-sm-12 rteright">
                <button type="submit" class="btn btn-primary">
                    Save Password
                </button>
            </div>
        </div>
    </form>
@stop