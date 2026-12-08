<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;


use App\User;

class UsersController extends Controller
{
    protected $validationFactory;
    protected $userRenewalFactory;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(\App\Http\Factories\ValidationFactory $validationFactory, \App\Http\Factories\UserRenewalFactory $userRenewalFactory)
    {
        $this->middleware('auth');
        $this->validationFactory = $validationFactory;
        $this->userRenewalFactory = $userRenewalFactory;
        \View::share('menu',$this->getMenu());
    }

    public function edit(User $user) {
	    $viewname = 'users.edit';
	    
	    if(empty($user->id)) {
			$user = User::where('id',\Auth::user()->id)->first();
			$viewname = 'users.profile';
		}

	    $existing = ['fname'=>$user->fname, 'lname'=>$user->lname, 'company'=>$user->company, 'email'=>$user->email];
	    
    	return view($viewname,compact('existing'));
    }

	public function update(Request $request) {
		if(!isset($request->uid) || empty($request->uid)) {
			$viewredirect = '/user/profile';
			$user = User::where('id',\Auth::user()->id)->first();
			
			if(!\Auth::validate(['email'=>$user->email,'password'=>$request->current_password])) {
				return \Redirect::to($viewredirect)->withErrors(['current_password'=>'The password entered is incorrect']);
			}
		} else {
			$viewredirect = '/user/lookup';
			$user=User::where('id',$request->uid)->first();
			// update specified user profile
		}
		
		$tovalidate = [
            'fname' => 'required|max:50',
            'lname' => 'required|max:50',
            'company' => 'required|max:150'
		];
		if($request->email!=$user->email) {
			$tovalidate['email']='required|email|max:255|confirmed|unique:users';
		} else {
			$tovalidate['email']='required|email|max:255|confirmed';
		}
		$this->validate($request,$tovalidate);

		$updatable=[
			'fname'=>$request->fname,
			'lname'=>$request->lname,
			'company'=>$request->company
		];
		if(isset($request->uid) && !empty($request->uid)) {
			$updatable['user_type'] = $request->user_type;
		}
		if($request->email!=$user->email) {
			$updatable['email'] = $request->email;
		}
		if(!empty($request->password)) {
			$this->validate($request,[
	            'password' => 'required|min:8|confirmed',
			]);
			$updatable['password']=bcrypt($request->password);
			$message = "Your password has been reset.";
		} else {
			$message = 'Your user profile has been successfully updated.';
		}
				
		$user->update($updatable);
		
		return \Redirect::to($viewredirect)->with('message',$message);
	}
		
	public function create(Request $request) {
        $this->validate($request, [
            'fname' => 'required|max:50',
            'lname' => 'required|max:50',
            'company' => 'required|max:150',
            'email' => 'required|email|max:255|confirmed|unique:users',
            'password' => 'required|min:8|max:20|confirmed',
        ]);
        
        $user = new User();
        $user->fname = $request['fname'];
        $user->lname = $request['lname'];
        $user->company = $request['company'];
        $user->email = $request['email'];
        $user->password = bcrypt($request['password']);
        $user->user_type = $request['user_type'];
        $user->answer1 = '';
        $user->answer2 = '';
        $user->approved = 1;
        $user->validated = 0;
        $user->logins = 0;
        $user->save();
        
        $this->validationFactory->sendValidationMail($user);

		return back()->with('message',trans('admin.account'));
	}
	
	public function newPassword() {
		if(\Auth::user()->logins==1) {
			return view('users.newpassword');
		}
		return redirect('/welcome');
	}
	
	public function savePassword(Request $request) {
		$this->validate($request,[
			'password'=>'required|min:8|max:20|confirmed',
		]);
		
		$user=\Auth::user();
		$user->password = bcrypt($request['password']);
		$user->save();
		
		return redirect('/welcome')->with('message','Your password has been saved.');
	}
	
	public function delete(User $user) {
		if(\Auth::user()->user_type=='Admin') {
			\DB::table('logins')->where('user_id',$user->id)->delete();
			\DB::table('sessions')->where('user_id',$user->id)->delete();
			\DB::table('user_activations')->where('user_id',$user->id)->delete();
			$user->delete();
		}
		return redirect('/user/lookup')->with('message','User deleted.');
	}
	    
}
