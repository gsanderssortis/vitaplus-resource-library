<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Education;
use App\Category;
use App\Event;
use App\AssociatedDocument;

class EducationController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        \View::share('menu',parent::getMenu());
    }
    
    public function list(Category $category, Category $subcategory) {
	    $sort = 'title';
	 	if(\Request::has('sort')) {
		 	if(\Request::get('sort')=='title' || \Request::get('sort')=='date_authored') {
			 	$sort = \Request::get('sort');
			 	if($sort=='date_authored')
			 		$sort='author_date';
		 	}
	 	}
	 	$sortdir = 'asc';
	 	if(\Request::has('dir')) {
		 	$sortdir = \Request::get('dir');
		}
	    $education = Education::where('category_id',$category->id)->where('subcategory_id',$subcategory->id)->orderBy($sort,$sortdir)->get();
	    
	    return view('education.list',compact('category','subcategory','education','sort','sortdir'));
    }

    public function view(Education $education) {
	    $education->viewed+=1;
	    $education->save();
	    
	    return view('education.view',compact('education'));
    }

    public function delete(Education $education) {
		$temp = AssociatedDocument::where('entity_id',$education->id)->where('entity_table','education')->delete();

		$education->delete();
    }
    
    public function category(Category $category=null) {
	    $categories = Category::where('section','education')->where('subcategory',0)->orderBy('name')->get();
	    
	    if(!is_null($category)) {
		    return view('education.category',compact('categories','category'));
		} else {
		    return view('education.category',compact('categories'));
		}
    }

	public function upload(Education $education=null) {
	    $categories = \DB::table('categories')->where('subcategory',0)->where('section','education')->get(['id','name']);
	    $subcategories = \DB::table('categories')->where('subcategory',1)->where('section','education')->get(['id','name']);

		if(is_null($education)) {
			return view('education.upload',compact('categories','subcategories'));
		} else {
			return view('education.upload',compact('education','categories','subcategories'));
		}
	}
		
	public function save(Request $request, Education $education=null) {
		if(is_null($education)) {
			$education=new Education;
		}
		$education->section = $request->section;
		$education->category_id = $request->category;
		$education->subcategory_id = $request->subcategory;
		$education->title = htmlspecialchars($request->title);
		$education->embed = htmlspecialchars($request->embed);
		$education->description = htmlspecialchars($request->description);
		$education->author_email = $request->author_email;
		$education->author_date = strtotime($request->author_date);
		$education->save();
		
		if(!is_null($education)) {
			$temp = AssociatedDocument::where('entity_id',$education->id)->where('entity_table','education')->delete();
		}
		$docs = explode(',',$request->associatedDocuments);
		foreach($docs as $doc) {
			if(!empty($doc)) {
				$associated = new AssociatedDocument;
				$associated->entity_id = $education->id;
				$associated->entity_table = "education";
				$associated->document_id = $doc;
				$associated->save();
			}
		}
		
		return \Redirect::route('education.list',[$education->category->slug, $education->subcategory->slug])->with('message',htmlspecialchars_decode($education->title).' has been saved.');
	}
}
