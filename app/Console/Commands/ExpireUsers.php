<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\User;

class ExpireUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete expired user accounts';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $users = User::where('notified_date','<',strtotime('14 days ago'))->get(['id','fname','lname','company','email']);
        
        $cnt=0;
        foreach($users as $user) {
	        \Mail::to($user->email)->send(new \App\Mail\AccountExpire(url('register')));
	        echo "Expiring account for $user->email\n";
	        \DB::table("user_activations")->where('user_id','=',$user->id)->delete();
	        $user->delete();
	        $cnt++;
        }
        \Mail::to(config('mail.adminemail'))->send(new \App\Mail\AdminAccountExpire($users));
        \Mail::to(env('ADMIN2_EMAIL'))->send(new \App\Mail\AdminAccountExpire($users));
        echo "$cnt accounts expired.\n";
    }
}
