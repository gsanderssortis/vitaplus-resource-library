<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use Illuminate\Http\Request;
use App\Event;
use App\Category;
use App\AssociatedDocument;

class EventsController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        \View::share('menu',parent::getMenu());
    }
    
    public function list(Category $category, Category $subcategory) {
	    $events = Event::where('category_id',$category->id)->where('subcategory_id',$subcategory->id)->orderBy('title','asc')->get();
	    
	    return view('events.list',compact('category','subcategory','events'));
    }
    
    public function category() {
	    $categories = Category::where('section','events')->where('subcategory',0)->has('event_category')->get();
	    
	    return view('events.category',compact('categories'));
    }

    public function delete(Event $event) {
		$temp = AssociatedDocument::where('entity_id',$event->id)->where('entity_table','events')->delete();
	    
	    $event->delete();
    }

	public function upload(Event $event=null) {
	    $categories = \DB::table('categories')->where('subcategory',0)->where('section','events')->get(['id','name']);
	    $subcategories = \DB::table('categories')->where('subcategory',1)->where('section','events')->get(['id','name']);

		if(is_null($event)) {
			return view('events.upload',compact('categories','subcategories'));
		} else {
			return view('events.upload',compact('event','categories','subcategories'));
		}
	}
		
	public function save(Request $request, Event $event=null) {
		if(is_null($event)) {
			$event=new Event;
		}
		$event->category_id = $request->category;
		$event->subcategory_id = $request->subcategory;
		$event->title = htmlspecialchars($request->title);
		$event->event_date = strtotime($request->event_date);
		$event->save();
		
		if(!is_null($event)) {
			$temp = AssociatedDocument::where('entity_id',$event->id)->where('entity_table','events')->delete();
		}
		$docs = explode(',',$request->associatedDocuments);
		foreach($docs as $doc) {
			if(!empty($doc)) {
				$associated = new AssociatedDocument;
				$associated->entity_id = $event->id;
				$associated->entity_table = "events";
				$associated->document_id = $doc;
				$associated->save();
			}
		}
		
		return \Redirect::route('events.list',[$event->category->slug, $event->subcategory->slug])->with('message',htmlspecialchars_decode($event->title).' has been saved.');
	}

}
