@extends('layouts.singlelayout')

@section('title')
	Reset Password
@stop

@section('content')
    <form class="form-horizontal" role="form" method="POST" action="{{ url('/password/reset') }}">
        {{ csrf_field() }}

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
	        <div class="col col-sm-12">
            <label for="email" class="control-label">E-Mail Address</label>

                <input id="email" type="email" class="form-control" name="email" value="{{ $email or old('email') }}" required autofocus>

                @if ($errors->has('email'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
	        <div class="col col-sm-12">
            <label for="password" class="control-label">Password</label>

                <input id="password" type="password" class="form-control" name="password" required>

                @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
	        <div class="col col-sm-12">
            <label for="password-confirm" class="control-label">Confirm Password</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>

                @if ($errors->has('password_confirmation'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group">
	        <div class="clearfix">
		        <div class="col-xs-6">
			        <p><span class="fa fa-lock lightblue-text small-icon"></span> <a href="/login">Back To Log In</a></p>
			        <p><span class="fa fa-home lightblue-text small-icon"></span> <a href="http://www.vitaplus.com">Vita Plus Home</a></p>
		        </div>
	            <div class="col-xs-6 rteright">
	                <button type="submit" class="btn btn-lg btn-danger">
	                    Reset
	                </button>
	            </div>
	        </div>
        </div>
    </form>
@endsection
