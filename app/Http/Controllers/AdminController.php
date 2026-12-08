<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\User;
use App\Document;
use App\Category;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('admin');
        \View::share('menu',parent::getMenu());
    }
    
    /**
     * Gather unapproved accounts and show list
     *
     * @return approval page view
     */
    public function approve() {
	    $users = User::where([['approved','=',0],['validated','=',1]])->orderBy('lname','asc')->orderBy('fname','asc')->get();
	    
	    return view('admin.approve',compact('users'));
    }
    
    /**
     * Save admin approval response for users
     *
     * @return /admin/approve
     */
    public function saveApprove(Request $request) {
	    $users = User::where([['approved','=',0],['validated','=',1]])->orderBy('lname','asc')->orderBy('fname','asc')->get();
	    
	    foreach($users as $user) {
		    $approve="approve".$user->id;
		    $usertype="user_type".$user->id;
		    if($request->{$approve}=="yes") {
			    $user->approved = 1;
			    $user->notified_date = NULL;
			    if($user->login_date<time())
			    	$user->login_date = time();
			    $user->user_type = $request->{$usertype};
			    $user->save();
			    if($user->approved && $user->validated) {
				    \Mail::to($user->email)->send(new \App\Mail\AccountApproval($user));
			    }
		    }
		    if($request->{$approve}=="no") {
			    $user->delete();
		    }
	    }
	    
	    return back()->with('message','Account approval responses saved.');
    }

	public function addUser() {
		return view('users.add');
	}

	public function userLookup(Request $request) {
		$user_type=$users=$user='';
		if(isset($request->user_type) && !empty($request->user_type)) {
			$user_type = $request->user_type;
			$users = User::where('user_type',$request->user_type)->orderBy('lname','asc')->orderBy('fname','asc')->get(['id','fname','lname']);
		}
		if(isset($request->uid) && !empty($request->uid)) {
			$users=$user_type='';
			$user = User::where('id',$request->uid)->first();
		}
		return view('admin.lookup',compact('users','user','user_type'));
	}
	
	public function specificUserLookup(User $user) {
		$user_type=$users='';
		return view('admin.lookup',compact('users','user','user_type'));
	}
	
	public function userList($user_type) {
		$users = User::where('user_type',ucfirst($user_type))->orderBy('lname','asc')->orderBy('fname','asc')->get(['id','fname','lname','company','email']);
		$user_type=parent::getUserTypeName($user_type);
		
		return view('admin.userlist',compact('users','user_type'));
	}
	
	public function statistics(Request $request) {
		$start=$end=$startraw=$endraw='';
		if(isset($request->start)) {
			$this->validate($request,[
				'start'=>'date|before:"+1 day"|required',
				'end'=>'date|before:"+1 day"|after:start|required'
			]);
			$start=$startraw=strtotime($request->start);
			$end=$endraw=strtotime($request->end." 23:59");
		}
		
		if(!empty($start) && !empty($end)) {
			$userlogin = \DB::table('users')
						->select(\DB::raw('user_type as data, count(*) as total'))
						->join('logins',function($join) {
							$join->on('logins.user_id','=','users.id');
						})
						->whereBetween('logins.login',[$start,$end])
						->groupBy('user_type')
						->get();
			$documentdownload = \DB::table('documents')
						->select(\DB::raw('category_id as data, count(*) as total'))
						->join('downloads',function($join) {
							$join->on('downloads.document_id','=','documents.id');
						})
						->whereBetween('downloads.dldate',[$start,$end])
						->groupBy('category_id')
						->get();
			$start=date("m/d/Y",$start);
			$end=date("m/d/Y",$end);
		} else {
			$userlogin = \DB::table('users')
						->select(\DB::raw('user_type as data, count(*) as total'))
						->join('logins',function($join) {
							$join->on('logins.user_id','=','users.id');
						})
						->groupBy('user_type')
						->get();
			$documentdownload = \DB::table('documents')
						->select(\DB::raw('category_id as data, count(*) as total'))
						->join('downloads',function($join) {
							$join->on('downloads.document_id','=','documents.id');
						})
						->groupBy('category_id')
						->get();
		}
		$users = \DB::table('users')
					->select(\DB::raw('user_type as data, count(*) as total'))
					->groupBy('user_type')
					->get();
		$documents = \DB::table('documents')
					->select(\DB::raw('category_id as data, count(*) as total'))
					->groupBy('category_id')
					->get();
					
		foreach($users as &$user) {
			$user->data = parent::getUserTypeName($user->data);
		}
		foreach($documents as &$document) {
			$document->data = parent::getCategoryName($document->data);
		}
		foreach($userlogin as &$user) {
			$user->data = parent::getUserTypeName($user->data);
		}
		foreach($documentdownload as &$document) {
			$document->data = parent::getCategoryName($document->data);
		}
		
		return view('admin.statistics',compact('start','end','startraw','endraw','users','documents','userlogin','documentdownload'));
	}
	
	public function statisticsUser($startraw = null,$endraw = null) {
		$start=$end='';
		if(!empty($startraw) && !empty($endraw)) {
			$users = \DB::table('users')
						->select('user_type','fname','lname','company','login_date',\DB::raw('count(*) as total'))
						->join('logins',function($join) {
							$join->on('logins.user_id','=','users.id');
						})
						->whereBetween('logins.login',[$startraw,$endraw])
						->groupBy('user_type','fname','lname','company','login_date')
						->orderBy('total','desc')
						->get();
			$start=date("m/d/Y",$startraw);
			$end=date("m/d/Y",$endraw);
		} else {
			$users = \DB::table('users')
						->select('user_type','fname','lname','company','login_date',\DB::raw('count(*) as total'))
						->join('logins',function($join) {
							$join->on('logins.user_id','=','users.id');
						})
						->groupBy('user_type','fname','lname','company','login_date')
						->orderBy('total','desc')
						->get();
		}
		foreach($users as &$user) {
			$user->login_date=date("m/y",$user->login_date);
		}
		
		return view('admin/stats/user',compact('start','end','startraw','endraw','users'));
	}

	public function statisticsDocument($startraw = null,$endraw = null) {
		$start=$end='';
		if(!empty($startraw) && !empty($endraw)) {
			$documents = \DB::table('documents')
						->select('category_id','subcategory_id','tertiarycategory_id','title','documents.author_date','documents.author_email',\DB::raw('count(*) as total'))
						->join('downloads',function($join) {
							$join->on('downloads.document_id','=','documents.id');
						})
						->whereBetween('downloads.dldate',[$startraw,$endraw])
						->groupBy('category_id','subcategory_id','tertiarycategory_id','title','documents.author_email','documents.author_date')
						->orderBy('total','desc')
						->get();
			$start=date("m/d/Y",$startraw);
			$end=date("m/d/Y",$endraw);
		} else {
			$documents = \DB::table('documents')
						->select('category_id','subcategory_id','tertiarycategory_id','title','documents.author_date','documents.author_email',\DB::raw('count(*) as total'))
						->join('downloads',function($join) {
							$join->on('downloads.document_id','=','documents.id');
						})
						->groupBy('category_id','subcategory_id','tertiarycategory_id','title','documents.author_email','documents.author_date')
						->orderBy('total','desc')
						->get();
		}
		foreach($documents as &$document) {
			$document->author_email = str_replace("@vitaplus.com","",$document->author_email);
			$document->author_date = date("m/y",$document->author_date);
			$document->category_id = parent::getCategoryName($document->category_id);
			if($document->subcategory_id!=0) {
				$document->subcategory_id = parent::getCategoryName($document->subcategory_id);
			}
			if($document->tertiarycategory_id!=0) {
				$document->tertiarycategory_id = parent::getCategoryName($document->tertiarycategory_id);
			}
		}
		
		return view('admin/stats/document',compact('start','end','startraw','endraw','documents'));
	}
	
	public function download($doc) {
		switch($doc) {
			case 'stats':
				return response()->download(storage_path('uploads/VPRL-stats.csv'),'VPRL-stats.csv',['content-type'=>'text/csv']);
		}
	}

    /**
     * Gather categories and show list
     *
     * @return page view
     */
    public function showCategories() {
	    $categories = Category::orderBy('section')->orderBy('subcategory','asc')->orderBy('weight','asc')->orderBy('name','asc')->withCount(['document_category','document_subcategory','event_category','event_subcategory'])->get();
	    
	    return view('admin.categories',compact('categories'));
    }

    /**
     * Delete category
     * @param Category
     *
     * @return page view
     */
    public function deleteCategory(Category $category) {
	    $category->delete();
	    die();
    }

    /**
     * Save new or edit exising category
     *
     * @return page view
     */
    public function saveCategory(Request $request) {
		$this->validate($request,[
			'name'=>'string|required'
		]);
		if(empty($request->slug)) {
			$exists = Category::where("name",$request->name)->where("section",$request->section)->first();
		} else {
			$exists = Category::where("name",$request->name)->where("section",$request->section)->where('slug','<>',$request->slug)->first();
		}
		
		if(!is_null($exists) && !empty($exists)) {
			return \Redirect::route('admin.categories')->with('message','There was an error saving the new category')->withErrors(['name'=>'The category <em>'.$request->name.'</em> already exists in '.$request->section])->withInput();
		}
		$oldcategory = '';
		$newweight = Category::select('weight')->get()->max('weight') + 1;
		if(!empty($request->slug)) {
			$category = Category::where('slug',$request->slug)->first();
			if(is_null($category)) {
				$category = new Category();
				$category->weight = $newweight;
			} else {
				$oldcategory = $category;
			}
		} else {
			$category = new Category();
			$category->weight = $newweight;
		}
		$category->name = htmlspecialchars($request->name);
		$category->section = $request->section;
		$category->subcategory = $request->subcategory;
		$category->save();
		
		if(!empty($oldcategory)) {
			if($oldcategory->subcategory==2 && $oldcategory->section=='documents' && $category->subcategory==1) {
				DB::table('documents')->where('tertiarycategory_id',$oldcategory->id)->update(['tertiarycategory_id'=>0,'subcategory_id'=>$category->id]);
			}
		}
		
		return $this->showCategories();	    
    }
    
    public function missingFiles() {
	    $docs = Document::get();
	    
	    foreach($docs as $doc) {
			$storagePath = 'documents/'.$doc['category_id'].'/'.$doc['subcategory_id'].'/';	
			//$filename = uniqid('',true).'.'.File::extension($storagePath.$doc->filename);
			
			if(!\Storage::exists($storagePath.$doc->filename)) {
				print $doc->original_filename." (".$doc->title.")<br>";
			}
	    }
    }
    
}
