<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use App\Category;
use App\Document;

class CategoriesController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        \View::share('menu',parent::getMenu());
    }

    /**
     * Page for a top level category, show list of subcategories
     * @param Category
     *
     * @return view
     */
    public function documentCategoryList(Category $category, Category $subcategory = null) {
	    $documents = Document::where('category_id',$category->id)->get();
	    $ids = $documents->pluck('subcategory_id');
	    
	    $list = Category::where('subcategory',1)->whereIn('id',$ids)->orderBy('name')->get();
	    
	    if(is_null($subcategory)) {
		    return view('categories.list',compact('category', 'list'));
		} else {
		    return view('categories.list',compact('category', 'subcategory', 'list'));
		}
    }

    
    /**
     * Get list of subcategories for a section and category
     * @param string, string
     *
     * @return JSON
     */
    public function getSubcategories(Category $category, $section, $area=null) {
	    switch($section) {
		    case 'events': $relation = 'event_subcategory'; break;
		    case 'education': $relation = 'education_subcategory'; break;
	    }
	    $subcategories = Category::where('subcategory',1)->whereHas($relation, function($query) use ($category,$area) {
		    $query->where('category_id',$category->id);
		    if(!is_null($area)) {
			    //$query->where('section',$area);
			}
		})->orderBy('name')->get();
	    $list = array();
	    foreach($subcategories as $item) {
		    $list[] = array('id'=>$item->id, 'slug'=>$item->slug, 'name'=>$item->name);
	    }
	    
	    return view('parts.categorylist',compact('list','category','section','area'))->render();
    }

    /**
     * Get list of tertiary categories for a section, category, and subcategory
     * @param string, string
     *
     * @return JSON
     */
    public function getTertiaryCategories(Category $category, Category $subcategory) {
	    if (Cache::has('tertiary-'.$category->id.'-'.$subcategory->id)) {
		    $tertiary = Cache::get('tertiary-'.$category->id.'-'.$subcategory->id);
		} else {
		    $tertiary = Category::where('section','documents')->where('subcategory',2)->whereHas('document_tertiarycategory', function($query) use ($category,$subcategory) {
			    	$query->where('category_id',$category->id)->where('subcategory_id',$subcategory->id);
				})->orderBy('name')->get();
		    Cache::put('tertiary-'.$category->id.'-'.$subcategory->id,$tertiary,120);
		}
		
	    $list = array();
	    foreach($tertiary as $item) {
		    $list[] = array('id'=>$item->id, 'slug'=>$item->slug, 'name'=>$item->name);
	    }

	    $withoutThird = Category::where('section','documents')->where('subcategory',1)->whereHas('document_subcategory', function($query) use ($category,$subcategory) {
			    	$query->where('category_id',$category->id)->where('subcategory_id',$subcategory->id)->where('tertiarycategory_id',0);
				})->count();

		if(empty($list) && $withoutThird) {
			return '';
		} else {
		    return view('parts.categorylist',compact('list','category','subcategory','withoutThird'))->render();
		}
	}

    /**
     * Page for a subcategory, show list of documents
     * @param Category
     *
     * @return view
     */
    public function categoryDocuments(Category $category, Category $subcategory, Category $tertiary=null) {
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
	    if(is_null($tertiary)) {
		    $documents = Document::where('category_id',$category->id)->where('subcategory_id',$subcategory->id)->where('tertiarycategory_id',0)->whereHas('document_permissions',function($query) {
			    if(\Auth::user()->user_type=='Admin') {
				    $query->where('user_type','All')->orWhere('user_type','Employ');
				} else {
				    $query->where('user_type','All')->orWhere('user_type',\Auth::user()->user_type);
				}
			})->orderBy($sort,$sortdir)->get();
		} else {
		    $documents = Document::where('category_id',$category->id)->where('subcategory_id',$subcategory->id)->where('tertiarycategory_id',$tertiary->id)->whereHas('document_permissions',function($query) {
			    if(\Auth::user()->user_type=='Admin') {
				    $query->where('user_type','All')->orWhere('user_type','Employ');
				} else {
				    $query->where('user_type','All')->orWhere('user_type',\Auth::user()->user_type);
				}
			})->orderBy($sort,$sortdir)->get();
		}
	    
	    if(is_null($tertiary)) {
		    return view('categories.documents',compact('category','subcategory','documents','sort','sortdir'));
		} else {
		    return view('categories.documents',compact('category','subcategory','tertiary','documents','sort','sortdir'));
		}
    }

    /**
     * Page for a subcategory, show list of documents
     * @param Category
     *
     * @return view
     */
    public function subcategoryDocuments(Category $category, Category $subcategory, Category $tertiary) {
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
	    $documents = Document::where('category_id',$category->id)->where('subcategory_id',$subcategory->id)->where('tertiarycategory_id',$tertiary->id)->whereHas('document_permissions',function($query) {
		    $query->where('user_type','All')->orWhere('user_type',\Auth::user()->user_type);
		})->orderBy($sort,$sortdir)->get();
	    
	    return view('categories.documents',compact('category','subcategory','tertiary','documents','sort'));
    }
}
