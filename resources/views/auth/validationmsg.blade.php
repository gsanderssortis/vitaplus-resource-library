@extends('layouts.singlelayout')

@section('title')
	Account Validation
@stop

<!-- Main Content -->
@section('content')
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

	<p>This account has already been validated or the validation token provided is invalid.</p>
@endsection
