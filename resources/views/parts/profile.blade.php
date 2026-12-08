<div class="row"><div class="row">
<h1 class="page-title">User Profile</h1>
</div></div>
<p class="red-note">All fields are required.</p>
    <form id="register_form" name="register_form" class="form-horizontal" role="form" method="POST" action="{{ url('/user/update') }}">
	    {{ method_field('PATCH') }}
        {{ csrf_field() }}
        <input type="hidden" name="uid" value="{{ old('uid',$user->id) }}">
        <div class="form-group">
            <label for="user_type" class="col col-sm-3 col-sm-offset-2 control-label">User Type</label>
            <div class="col col-sm-4">
                <select id="user_type" class="form-control" name="user_type">
                	<option value="Admin" @if($user->user_type=='Admin') selected @endif>Administrator</option>
                	<option value="Employ" @if($user->user_type=='Employ') selected @endif>Employee</option>
                    <option value="Dealer" @if($user->user_type=='Dealer') selected @endif>Dealer</option>
                    <option value="Prod" @if($user->user_type=='Prod') selected @endif>Producer</option>
                    <option value="Ind" @if($user->user_type=='Ind') selected @endif>Industry</option>
                </select>
			</div>
        </div>

        <div class="form-group{{ $errors->has('fname') ? ' has-error' : '' }}">
	        <label for="fname" class="col col-sm-3 col-sm-offset-2 control-label">First Name</label>

	        <div class="col col-sm-4">
                <input id="fname" type="text" class="form-control" name="fname" value="{{ old('fname',$user->fname) }}" required autofocus>

                @if ($errors->has('fname'))
                    <span class="help-block">
                        <strong>{{ $errors->first('fname') }}</strong>
                    </span>
                @endif
	        </div>
        </div>
        <div class="form-group{{ $errors->has('lname') ? ' has-error' : '' }}">
            <label for="lname" class="col col-sm-3 col-sm-offset-2 control-label">Last Name</label>

	        <div class="col col-sm-4">
                <input id="lname" type="text" class="form-control" name="lname" value="{{ old('lname',$user->lname) }}" required autofocus>

                @if ($errors->has('lname'))
                    <span class="help-block">
                        <strong>{{ $errors->first('lname') }}</strong>
                    </span>
                @endif
	        </div>
        </div>
        <div class="form-group{{ $errors->has('company') ? ' has-error' : '' }}">
            <label for="company" class="col col-sm-3 col-sm-offset-2 control-label">Company/Farm</label>

	        <div class="col col-sm-4">
                <input id="company" type="text" class="form-control" name="company" value="{{ old('company',$user->company) }}" required autofocus>

                @if ($errors->has('company'))
                    <span class="help-block">
                        <strong>{{ $errors->first('company') }}</strong>
                    </span>
                @endif
	        </div>
        </div>

        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
            <label for="email" class="col col-sm-3 col-sm-offset-2 control-label">E-Mail Address</label>

	        <div class="col col-sm-4">
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email',$user->email) }}" required>

                @if ($errors->has('email'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
	        </div>
        </div>

        <div class="form-group{{ $errors->has('email_confirmation') ? ' has-error' : '' }}">
            <label for="email-email_confirmation" class="col col-sm-3 col-sm-offset-2 control-label">Confirm E-mail Address</label>

	        <div class="col col-sm-4">
                <input id="email_confirm" type="email" class="form-control" name="email_confirmation" value="{{ old('email_confirmation',$user->email) }}" required>

                @if ($errors->has('email_confirmation'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email_confirmation') }}</strong>
                    </span>
                @endif
	        </div>
        </div>
        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
            <label for="password" class="col col-sm-3 col-sm-offset-2 control-label">Password</label>

	        <div class="col col-sm-4">
                <input id="password" type="password" class="form-control" name="password">

                @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
	        </div>
        </div>

        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
            <label for="password-confirm" class="col col-sm-3 col-sm-offset-2 control-label">Confirm Password</label>

	        <div class="col col-sm-4">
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
            <div class="col-sm-7 col-sm-offset-2 rteright">
                <button type="submit" class="btn btn-primary">
                    Update User
                </button>
            </div>
        </div>
    </form>
    <form id="register_form" name="register_form" class="form-horizontal" role="form" method="POST" action="{{ url('/user/delete') }}/{{ $user->id }}" onsubmit="return formConfirmation();">
	    {{ method_field('DELETE') }}
        {{ csrf_field() }}
        <div class="form-group">
            <div class="col-sm-7 col-sm-offset-2 rteright">
                <button type="submit" class="btn btn-danger">
                    Delete User
                </button>
            </div>
        </div>
    </form>
