<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    //protected $redirectTo = '/welcome';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest', ['except' => 'logout']);
    }
    
    
	protected function authenticated(Request $request, $user) {
        \App\Login::insert([
            'user_id'=>\Auth::id(),
            'login'=>time()
        ]);
        $user = \Auth::user();
        $user->logins++;
        $user->login_date=time();
        $user->save();
		if ( $user->logins==1 ) {
			//return redirect()->route('profile')->with('message','Please change your account password before continuing.');
			return redirect()->route('profile');
		}
		
		return redirect()->route('welcome');
	}

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $credentials = $this->credentials($request);
        
        if(\Auth::validate($credentials)) {
	        $user = \App\User::where('email',$request->email)->first();
	        
	        if(!$user->validated) {
		        return \Redirect::to('/login')->with('validationWarning',true);
	        }
	        if(!is_null($user->notified_date) && $user->notified_date!=0) {
		        return \Redirect::to('/login')->with('renewalWarning',true);
	        }
	        if(!$user->approved) {
		        return \Redirect::to('/login')->with('approvalWarning',true);
	        }
        }

        if ($this->guard()->attempt($credentials, $request->has('remember'))) {
            $res = $this->sendLoginResponse($request);
            return $res;
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

}
