@extends('layouts.singlelayout')

@section('title')
	Secure Login or <a href="{{ url('/register') }}">Register Now</a>
@stop

@section('content')
    @if (session('validationMessage'))
	    <div class="alert alert-success">
	        {{ trans('auth.validationMessage') }}
	    </div>
	@endif
	@if (session('validationWarning'))
	    <div class="alert alert-warning">
	        <p>{{ trans('auth.validationWarning') }}</p>
	        <p><a href="/user/validate">{{ trans('auth.validationLink') }}</a></p>
	    </div>
	@endif
	@if (session('approvalMessage'))
	    <div class="alert alert-success">
	        <p>{{ trans('auth.approvalMessage') }}</p>
	    </div>
	@endif
	@if (session('approvalWarning'))
	    <div class="alert alert-warning">
	        <p>{{ trans('auth.approvalWarning') }}</p>
	    </div>
	@endif
	@if (session('renewalMessage'))
	    <div class="alert alert-success">
	        <p>{{ trans('auth.renewalMessage') }}</p>
	    </div>
	@endif
	@if (session('renewalWarning'))
	    <div class="alert alert-warning">
	        <p>{{ trans('auth.renewalWarning') }}</p>
	    </div>
	@endif
    <form class="form-horizontal" role="form" method="POST" action="{{ url('/login') }}">
        {{ csrf_field() }}

        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
            <div class="col col-sm-12">
            	<label for="email" class="control-label">E-Mail Address</label>

                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>

                @if ($errors->has('email'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
	        <div class="clearfix">
		        <div class="col col-sm-5">
					<label for="password" class="control-label">Password</label>
		        </div>
		        <div class="col col-sm-7 hidden-xs rteright">
	                <a href="{{ url('/password/reset') }}" class="label-link">
	                    Forgot Your Password?
	                </a>
		        </div>
	        </div>
			<div class="clearfix">
	            <div class="col col-xs-12">
	                <input id="password" type="password" class="form-control" name="password" required>
	
	                @if ($errors->has('password'))
	                    <span class="help-block">
	                        <strong>{{ $errors->first('password') }}</strong>
	                    </span>
	                @endif
	            </div>
			</div>
			<div class="clearfix">
	            <div class="col col-xs-12 rteright visible-xs">
	               	<a href="{{ url('/password/reset') }}">
	                    Forgot Your Password?
	                </a>
	            </div>
			</div>
        </div>

        <div class="form-group rteleft">
            <div class="col col-xs-12">
                <div class="checkbox">
                    <label>
                        <input type="checkbox" name="remember"> Remember Me
                    </label>
                </div>
            </div>
        </div>

        <div class="form-group">
		        <div class="col col-xs-7">
			        <p><span class="fa fa-plus lightblue-text small-icon"></span> <a href="{{ url('/register') }}">New User</a></p>
			        <p><span class="fa fa-home lightblue-text small-icon"></span> <a href="http://www.vitaplus.com">Vita Plus Home</a></p>
		        </div>
	            <div class="col col-xs-5 rteright">
	                <button type="submit" class="btn btn-lg btn-danger">
	                    Login
	                </button>
	            </div>
        </div>
    </form>
@endsection
