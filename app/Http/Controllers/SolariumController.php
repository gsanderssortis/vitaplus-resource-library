<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Document;

class SolariumController extends Controller
{
    protected $solarium;

    public function __construct(\App\Http\Factories\SolariumFactory $solarium)
    {
        $this->middleware('auth');
        $this->solarium = $solarium;
        \View::share('menu',parent::getMenu());
    }

    public function ping() {
	    return $this->solarium->ping();
    }
  /* 
    public function testsearch(Request $request) { 
        // dd($this->solarium->searchSolr($request));
        // dd($this->solarium->searchEducation($request));
        // dd($this->solarium->testsearchWebsite($request));
         $resultset = (object)[
                    'documents'=>$this->solarium->searchSolr($request),
                    'education'=>$this->solarium->searchEducation($request),
                    'website'=>$this->solarium->searchWebsite($request)
         ];
         // dd($resultset);

         $param = (!is_null($request->query('q')))?$request->query('q'):'';
         $sort = (!is_null($request->query('sort')))?$request->query('sort'):'';
         $sortdir = (!is_null($request->query('dir')))?$request->query('dir'):'';

         return view('search.result',['resultset'=>$resultset,'query'=>$param,'sort'=>$sort,'sortdir'=>$sortdir]);
    }*/
    public function search(Request $request) {
            $resultset = (object)[
		    'documents'=>$this->solarium->searchSolr($request),
		    'education'=>$this->solarium->searchEducation($request),
		    'website'=>$this->solarium->searchWebsite($request)
	    ];
 	   // dd($resultset);
	    
	    $param = (!is_null($request->query('q')))?$request->query('q'):'';
	    $sort = (!is_null($request->query('sort')))?$request->query('sort'):'';
	    $sortdir = (!is_null($request->query('dir')))?$request->query('dir'):'';
	    
	    return view('search.result',['resultset'=>$resultset,'query'=>$param,'sort'=>$sort,'sortdir'=>$sortdir]);
    }
    
    public function indexAll() {
	    $document = Document::first();

	    return $this->indexNext($document);
    }
    
    public function indexNext(Document $document) {
	    $indexed = $this->solarium->addDocument($document,'update/extract');
	    
	    $next = Document::where('id','>',$document->id)->first();
	    
	    return view('pages.solrindex',compact('document','next','indexed'));
    }

    public function indexOne(Document $document) {
	    $indexed = $this->solarium->addDocument($document,'update/extract');
	    
	    dd($indexed);
	    //$next = Document::where('id','>',$document->id)->first();
	    
//	    return view('pages.solrindex',compact('document','next','indexed'));
    }

    public function indexMany($start) {
	    $last = \DB::table('documents')->latest()->first();
	    for($i=$start;$i<=$last->id;$i++) {
		    $document = Document::where("id",$i)->first();
		    if(!is_null($document)) {
			    try {
				    $indexed = $this->solarium->addDocument($document,'update/extract');
				} catch(\Exception $e) {
					var_dump($i,$document);
				}
			}
		    //sleep(1);
	    }
	    	    
	    return \Redirect::to('/document/upload');
	    //dd($indexed);
	    //$next = Document::where('id','>',$document->id)->first();
	    
//	    return view('pages.solrindex',compact('document','next','indexed'));
    }
}

