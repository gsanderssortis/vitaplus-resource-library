<?php

namespace App\Http\Factories;

use App\User;
use App\Http\Repositories\ValidationRepo;

class UserRenewalFactory
{
    protected $validationRepo;
    protected $mailer;
    protected $resendAfter = 24;

    public function __construct(ValidationRepo $validationRepo)
    {
        $this->validationRepo = $validationRepo;
    }

    public function sendRenewalMail(User $user)
    {
        if (!$this->shouldSend($user)) {
            return;
        }

        $token = $this->validationRepo->createValidation($user,true);

        $link = url('user/renew', [$token]);
        
        \Mail::to($user->email)->send(new \App\Mail\AccountNotify($link));
        //\Mail::to(config('mail.adminemail'))->send(new \App\Mail\AdminAccountNotify($user));
        //\Mail::to(env('ADMIN2_EMAIL'))->send(new \App\Mail\AdminAccountNotify($user));
    }

    public function validateUser($token)
    {
        $validation = $this->validationRepo->getValidationByToken($token);

        if ($validation === null) {
	        die("can't find token");
            return null;
        }

        $user = User::find($validation->user_id);

        $user->approved = 0;

        $user->save();
        
        $this->validationRepo->deleteValidation($token);
        
        \Mail::to(config('mail.adminemail'))->send(new \App\Mail\AdminAccountNotify($user));
        \Mail::to(env('ADMIN2_EMAIL'))->send(new \App\Mail\AdminAccountNotify($user));

        return $user;
    }

    private function shouldSend(User $user)
    {
        return is_null($user->notified_date) || $user->notified_date==0;
    }
}