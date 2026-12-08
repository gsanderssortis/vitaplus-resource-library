@extends('layouts.singlelayout')

@section('title')
	Resend Account Validation E-mail
@stop

<!-- Main Content -->
@section('content')
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form class="form-horizontal" role="form" method="POST" action="{{ url('/user/validate/resend') }}">
        {{ csrf_field() }}

        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
	        <div class="col col-sm-12">
		        <p>Enter your e-mail address on record.</p>
            <label for="email" class="control-label">E-Mail Address</label>

                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

                @if ($errors->has('email'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>
        </div>
		<p>&nbsp;</p>
        <div class="form-group">
	        <div class="col-xs-6">
		        <p><span class="fa fa-lock lightblue-text small-icon"></span> <a href="/login">Back To Log In</a></p>
		        <p><span class="fa fa-home lightblue-text small-icon"></span> <a href="http://www.vitaplus.com">Vita Plus Home</a></p>
	        </div>
            <div class="col-xs-6 rteright">
                <button type="submit" class="btn btn-lg btn-danger">
                    Send
                </button>
            </div>
        </div>
    </form>
@endsection
