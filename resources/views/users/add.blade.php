
@extends('layouts.layout')

@section('title')
	Administration - Add User
@stop

@section('content')
	<p class="red-note">All fields are required.</p>
    <form id="register_form" name="register_form" class="form-horizontal" role="form" method="POST" action="{{ url('/user/create') }}">
        {{ csrf_field() }}
        <div class="form-group">
            <label for="user_type" class="col col-sm-5 control-label">User Type</label>
            <div class="col col-sm-7">
                <select id="user_type" class="form-control" name="user_type">
                	<option value="Admin">Administrator</option>
                	<option value="Employ" selected="selected">Vita Plus Employee</option>
                    <option value="Dealer">Dealer</option>
                </select>
			</div>
        </div>

        <div class="form-group{{ $errors->has('fname') ? ' has-error' : '' }}">
	        <label for="fname" class="col col-sm-5 control-label">First Name</label>

	        <div class="col col-sm-7">
                <input id="fname" type="text" class="form-control" name="fname" value="{{ old('fname') }}" required autofocus>

                @if ($errors->has('fname'))
                    <span class="help-block">
                        <strong>{{ $errors->first('fname') }}</strong>
                    </span>
                @endif
	        </div>
        </div>
        <div class="form-group{{ $errors->has('lname') ? ' has-error' : '' }}">
            <label for="lname" class="col col-sm-5 control-label">Last Name</label>

	        <div class="col col-sm-7">
                <input id="lname" type="text" class="form-control" name="lname" value="{{ old('lname') }}" required autofocus>

                @if ($errors->has('lname'))
                    <span class="help-block">
                        <strong>{{ $errors->first('lname') }}</strong>
                    </span>
                @endif
	        </div>
        </div>
        <div class="form-group{{ $errors->has('company') ? ' has-error' : '' }}">
            <label for="company" class="col col-sm-5 control-label">Company/Farm</label>

	        <div class="col col-sm-7">
                <input id="company" type="text" class="form-control" name="company" value="{{ old('company') }}" required autofocus>

                @if ($errors->has('company'))
                    <span class="help-block">
                        <strong>{{ $errors->first('company') }}</strong>
                    </span>
                @endif
	        </div>
        </div>

        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
            <label for="email" class="col col-sm-5 control-label">E-Mail Address</label>

	        <div class="col col-sm-7">
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

                @if ($errors->has('email'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
	        </div>
        </div>

        <div class="form-group{{ $errors->has('email_confirmation') ? ' has-error' : '' }}">
            <label for="email-email_confirmation" class="col col-sm-5 control-label">Confirm E-mail Address</label>

	        <div class="col col-sm-7">
                <input id="email_confirm" type="email" class="form-control" name="email_confirmation" value="{{ old('email_confirmation') }}" required>

                @if ($errors->has('email_confirmation'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email_confirmation') }}</strong>
                    </span>
                @endif
	        </div>
        </div>
        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
            <label for="password" class="col col-sm-5 control-label">Password</label>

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
                    Add User
                </button>
            </div>
        </div>
    </form>
@stop