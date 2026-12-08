<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Factories\SolariumFactory;
use App\Document;
use App\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('home');
    }

    public function test()
    {	   
	    echo "<p>Test page.</p>";
	    
	     
	    $list = Document::where('expired',1)->whereNotIn('id',function($query) {
			    $query->select('id')->from('edit_documents');
			})->get(['author_email'])->pluck('author_email')->toArray();
			
	    $users = User::whereIn('email',$list)->get();

		dd($users);
/*
		if(!$solarium->testQuery()) {
			$next = Document::first();
			$count = 0;
			while(!empty($next) && !is_null($next) && $count < 3) {
				$indexed = $this->solarium->addDocument($next,'update/extract');
				sleep(1);
				$count++;
				$next = Document::where('id','>',$next->id)->first();
			}
		}
*/
		
	}

}
