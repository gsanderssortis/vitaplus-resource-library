<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Cache;
use App\Document;
use App\Unit;

class PagesController extends Controller
{	

    public function index() {
	    return $this->welcome();
	}
	
	public function welcome() {
	    $documentCount = Document::where("author_email",\Auth::user()->email)->where("expired",1)->whereNotIn('id',function($query) {
			    $query->select('id')->from('edit_documents');
			})->orderBy('title','asc')->count();

	    $documents = Document::where("author_email",\Auth::user()->email)->where("expired",1)->whereNotIn('id',function($query) {
			    $query->select('id')->from('edit_documents');
			})->orderBy('title','asc')->take(12)->get();
	    
	    $userApprove = 0;
	    if(\Auth::user()->user_type=="Admin") {
		    $userApprove = \App\User::where([['approved','=',0],['validated','=',1]])->count();
	    }
	    
	    return view('pages.welcome',compact('documents','documentCount','userApprove'));
	}

    public function contact() {
		$phone = ['1.800.362.8334'];
		$help = ['608.250.4257 or <a href="mailto:aslattery@vitaplus.com?subject=Resource%20Library%20Help">aslattery@vitaplus.com</a> (Andrea Slattery)','608.250.4205 or <a href="mailto:mstieve@vitaplus.com?subject=Resource%20Library%20Help">mstieve@vitaplus.com</a> (Marjorie Stieve)'];
		$mailingaddress = ['PO Box 259126','Madison, WI 53713-9126'];
		$address = ['2514 Fish Hatchery Road','Madison, WI 53725-9126'];
		
		
		return view('pages.contact',compact('phone','mailingaddress','address','help'));
    }
    
    public function help() {
    	return view('pages.help');
    }

    public function unauthorized() {
    	return view('pages.unauthorized');
    }
    
	public function uploadSection() {
	    if (Cache::has('categorylists')) {
		    $categories = Cache::get('categorylists');
		} else {
		    $categories = array();
		    $categories[0] = \DB::table('categories')->where('subcategory',0)->where('section','documents')->orderBy('name')->get(['id','name']);
		    $categories[1] = \DB::table('categories')->where('subcategory',1)->where('section','documents')->orderBy('name')->get(['id','name']);
		    $categories[2] = \DB::table('categories')->where('subcategory',2)->where('section','documents')->orderBy('name')->get(['id','name']);
		    Cache::put('categorylists',$categories,120);
		}
		
		return view('parts.uploadsection',compact('categories'));
	}
}
