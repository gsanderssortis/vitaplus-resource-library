<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\User;

class NotifyUsers extends Command
{
	protected $userRenewalFactory;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:notify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify inactive users of account expiration';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(\App\Http\Factories\UserRenewalFactory $userRenewalFactory)
    {
        parent::__construct();
        $this->userRenewalFactory = $userRenewalFactory;
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
	    // dealers get 6 months, employee & producer get 12 months
	    $users = User::where(function($k) {
		    		$k->where([['user_type','=','Dealer'],['validated','=','1'],['approved','=','1']])
		    			->where(function($l) {
			    			$l->where('notified_date','=','0')
			    				->orWhereNull('notified_date');
			    		})
		    			->where('login_date','<=',strtotime("-6 months", time()));
		    		})
	    			->orWhere(function($k) {
		    		$k->where([['user_type','<>','Dealer'],['user_type','<>','Employ'],['user_type','<>','Admin'],['validated','=','1'],['approved','=','1']])
		    			->where(function($l) {
			    			$l->where('notified_date','=','0')
			    				->orWhereNull('notified_date');
			    		})
		    			->where('login_date','<=',strtotime("-1 year", time()));
		    		})
	    			->get();
	    			
	    $cnt=0;
		foreach($users as $user) {
			$this->userRenewalFactory->sendRenewalMail($user);
			$cnt++;
		}
		echo "$cnt account renewals sent.\n";
    }
}
