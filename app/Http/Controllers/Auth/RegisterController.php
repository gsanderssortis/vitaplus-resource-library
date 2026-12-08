<?php

namespace App\Http\Controllers\Auth;

use App\User;
use Validator;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Auth\Events\Registered;
use Symfony\Component\HttpFoundation\IpUtils;
use GuzzleHttp\Client;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    protected $redirectTo = '/login';
    protected $validationFactory;
    protected $userRenewalFactory;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(\App\Http\Factories\ValidationFactory $validationFactory, \App\Http\Factories\UserRenewalFactory $userRenewalFactory)
    {
        $this->middleware('guest');
        $this->validationFactory = $validationFactory;
	$this->userRenewalFactory = $userRenewalFactory;
	$this->client = new \GuzzleHttp\Client();
    }


    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
	$recaptcha = $request->input('g-recaptcha-response');
       // echo 'Recaptch - '.$recaptcha;
        if (is_null($recaptcha)) {
             $request->session()->flash('message', "  Please complete the recaptcha again to proceed. ");
             return redirect()->back();
        }

        $url = "https://www.google.com/recaptcha/api/siteverify";
       // echo 'Config --'. config('services.recaptcha.secret');
       // echo 'IP-'.IpUtils::anonymize($request->ip());
        $params = [
              'secret' => config('services.recaptcha.secret'),
              'response' => $recaptcha,
              'remoteip' => IpUtils::anonymize($request->ip())
        ];
        //echo implode(',', $params);
        $resp = $this->client->post($url,
                ['form_params'=>[
                    'secret' => config('services.recaptcha.secret'),
                    'response' => $recaptcha,
                    'remoteip' => IpUtils::anonymize($request->ip())
                ]]
        );
        $response = json_decode((string)$resp->getBody());
        //echo $response->success;
        if ($response->success == 1) {
           $this->validator($request->all())->validate();

           event(new Registered($user = $this->create($request->all())));
        
           $this->validationFactory->sendValidationMail($user);

	     //$this->guard()->login($user);

           return redirect($this->redirectPath())->with('validationMessage',true);
	} else {
           $request->session()->flash('message', "  Please complete the recaptcha again to proceed. ");
           return redirect()->back();
        }
    }
    
    public function validateUser($token)
	{
	    if ($user = $this->validationFactory->validateUser($token)) {
		    if($user->approved) {
		        auth()->login($user);
				\App\Login::insert([
		            'user_id'=>$user->id,
		            'login'=>time()
	            ]);		        
	            $user->logins++;
		        $user->login_date=time();
		        $user->save();
				return redirect('/user/password')->with('message',trans('auth.validationNoApproval'));
			}

			return redirect($this->redirectTo)->with('approvalMessage',true);
	    }
	    return view('auth.validationmsg');
	}
	
	public function approveUser(User $user) {
		$user->approved = 1;
		$user->save();
		
		// send user approved email
		// redirect admin to approval page
	}

    public function needValidation()
	{
		return view('auth.validation');
	}
	
	public function resendValidation(Request $request) {
        $this->validate($request, [
            'email' => 'required|email|max:255'
        ]);
		
		$user=User::where('email',$request->email)->first();
		$this->validationFactory->sendValidationMail($user,true);
		
		return redirect($this->redirectPath())->with('validationMessage',true);
	}

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'fname' => 'required|max:50',
            'lname' => 'required|max:50',
            'company' => 'required|max:150',
            'email' => 'required|email|max:255|confirmed|unique:users',
	    'password' => 'required|min:8|confirmed',
	    'user_type' => 'required|not_in:0',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        return User::create([
            'fname' => $data['fname'],
            'lname' => $data['lname'],
            'company' => $data['company'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'answer1' => $data['answer1'],
            'answer2' => $data['answer2'],
            'user_type' => $data['user_type'],
            'logins' => 0
        ]);
    }

    public function renew($token) {
	    if ($user = $this->userRenewalFactory->validateUser($token)) {
			return redirect($this->redirectTo)->with('renewalMessage',true);
		} else {
			return redirect($this->redirectTo);
	    }
	    abort(404);
	}
}
