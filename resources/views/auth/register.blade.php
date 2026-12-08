@extends('layouts.singlelayout')

@section('header')
@stop

@section('title')
	Account Registration
@stop

@section('content')
	<p class="red-note">All fields are required.</p>
    <form id="register_form" name="register_form" class="form-horizontal" role="form" method="POST" action="{{ url('/register') }}">
        {{ csrf_field() }}
        <div class="clearfix">
        <div class="col col-xs-12">

        <div class="form-group{{ $errors->has('fname') ? ' has-error' : '' }}">
            <label for="fname" class="control-label">First Name</label>

                <input id="fname" type="text" class="form-control" name="fname" value="{{ old('fname') }}" required autofocus>

                @if ($errors->has('fname'))
                    <span class="help-block">
                        <strong>{{ $errors->first('fname') }}</strong>
                    </span>
                @endif
        </div>
        <div class="form-group{{ $errors->has('lname') ? ' has-error' : '' }}">
            <label for="lname" class="control-label">Last Name</label>

                <input id="lname" type="text" class="form-control" name="lname" value="{{ old('lname') }}" required>

                @if ($errors->has('lname'))
                    <span class="help-block">
                        <strong>{{ $errors->first('lname') }}</strong>
                    </span>
                @endif
        </div>
        <div class="form-group{{ $errors->has('company') ? ' has-error' : '' }}">
            <label for="company" class="control-label">Company/Farm</label>

                <input id="company" type="text" class="form-control" name="company" value="{{ old('company') }}" required>

                @if ($errors->has('company'))
                    <span class="help-block">
                        <strong>{{ $errors->first('company') }}</strong>
                    </span>
                @endif
        </div>

        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
            <label for="email" class="control-label">E-Mail Address</label>

                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

                @if ($errors->has('email'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
        </div>

        <div class="form-group{{ $errors->has('email_confirmation') ? ' has-error' : '' }}">
            <label for="email-email_confirmation" class="control-label">Confirm E-mail Address</label>

                <input id="email-email_confirmation" type="email" class="form-control" name="email_confirmation" required>

                @if ($errors->has('email_confirmation'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email_confirmation') }}</strong>
                    </span>
                @endif
        </div>

        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
            <label for="password" class="control-label">Password</label>

                <input id="password" type="password" class="form-control" name="password" required>

                @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
        </div>

        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
            <label for="password-confirm" class="control-label">Confirm Password</label>

                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>

                @if ($errors->has('password_confirmation'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                    </span>
                @endif
        </div>
        
        <div class="form-group{{ $errors->has('user_type') ? ' has-error' : '' }}">
            <label for="user_type" class="control-label">Choose your user type</label>
                <select id="user_type" class="form-control" name="user_type" onchange="toggleRegisterQuestions();">
                        <option value="" selected="selected">Please select</option>
                	<option value="Employ">Vita Plus Employee</option>
                        <option value="Dealer">Dealer</option>
                </select>
        </div>
        <div class="form-group question1" style="display:none;">
            <label for="answer1" class="control-label">My Vita Plus consultant and/or dealer is</label>
                <input id="answer1" type="text" class="form-control" name="answer1" value="{{ old('answer1') }}">
        </div>
        <div class="form-group question2" style="display:none;">
            <label for="answer2" class="control-label">Relationship with Vita Plus</label>
                <input id="answer2" type="text" class="form-control" name="answer2" value="{{ old('answer2') }}">
        </div>
		<p>&nbsp;</p>
        <div class="form-group">
	        <div class="clearfix">
		        <div class="col-xs-6">
			        <p><span class="fa fa-lock lightblue-text small-icon"></span> <a href="/login">Back To Log In</a></p>
			        <p><span class="fa fa-home lightblue-text small-icon"></span> <a href="http://www.vitaplus.com">Vita Plus Home</a></p>
		        </div>
	            <div class="col-xs-6 rteright">
	                <button type="submit" class="btn btn-lg btn-danger">
	                    Register
	                </button>
	            </div>
	        </div>
        </div>
        
        </div>
        </div>
    </form>
@endsection
