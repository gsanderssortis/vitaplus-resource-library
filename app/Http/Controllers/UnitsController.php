<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Unit;
// use DB;

// when saving unit, icon file goes in public/images/icons/units

class UnitsController extends Controller
{
    public function index() {
	    
	    //$units = DB::table('units')->get();
	    $units = Unit::all();
    	return view('units.index',compact('units'));
    }
    
    public function show(Unit $unit) {
    	return view('units.show',compact('unit'));
    }

    public function documents(Unit $unit) {
	    $unit->load('documents');
	    
	    foreach($unit->documents as &$document) {
		    $document->author_date = date("m/y",$document->author_date);
		    $document->author_email = substr($document->author_email,0,strpos($document->author_email,"@"));
	    }
    	return view('units.documents',compact('unit'));
    }
    
}
