<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'fname', 'lname', 'email', 'user_type', 'password','answer1','answer2','company', 'approved', 'validated', 'login_date', 'notified_date', 'created_at', 'logins'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function logins() {
    	return $this->hasMany(Login::class);
    }

    public function documents() {
    	return $this->hasMany('App\Document','author_email','email');
    }

	public function isAdmin() {
		return $this->user_type=='Admin';
	}

	public function isActive() {
		return $this->approved==1;
	}

	public function isValid() {
		return $this->validated==1;
	}
	
	public function isExpired() {
		if($this->user_type=='Dealer') {
			$cutdate = strtotime("-6 months", time());
		} else {
			$cutdate = strtotime("-12 months", time());
		}
		
		return $this->login_date<$cutdate;		
	}
}
