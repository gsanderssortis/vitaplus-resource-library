<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

use DateTime;

use App\Http\Requests;

use App\Document;
use App\DocumentPermission;
use App\Category;

class DocumentsController extends Controller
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

    public function download(Document $document) {
	    \DB::table('downloads')->insert(['document_id' => $document->id, 'dldate' => time(), 'created_at'=>date("Y-m-d H:i:s")]);
	    \DB::table('documents')->where('id',$document->id)->increment('downloaded');
	    return \Response::download(storage_path('app/documents/'.$document->category_id."/".$document->subcategory_id."/".$document->filename),$document->original_filename,['expires'=>0,'cache-control'=> 'must-revalidate, post-check=0, pre-check=0','content-type'=>parent::getContentType($document->filename)]);
    }
    
    public function downloadAll(Request $request) {
	    if(!is_null($request->documents)) {
		    $fileID = array_keys($request->documents);
	    
		    $filename = storage_path('app/downloads/'.uniqid('',true).'.zip');

		    $zip = new \Chumper\Zipper\Zipper;
		    
		    $zip->make($filename);
		    
		    $files = Document::whereIn('id',$fileID)->get();
		    foreach($files as $file) {
			    $zip->addString($file->original_filename,Storage::get('documents/'.$file->category_id.'/'.$file->subcategory_id.'/'.$file->filename));
		    }
		    
		    $zip->close();
		    
		    return response()->download($filename,'vitaplus-files.zip',['expires'=>0,'cache-control'=> 'must-revalidate, post-check=0, pre-check=0','content-type'=>'application/zip']);
		} else {
			return \Redirect::back();
		}
	    
    }

	public function upload() {
		return view('documents.upload');
	}

    public function delete(Document $document, $cat, $subcat) {
	    \DB::table('document_permissions')->where('document_id',$document->id)->delete();
	    \DB::table('downloads')->where('document_id',$document->id)->delete();
	    \DB::table('associated_documents')->where('document_id',$document->id)->delete();
	    \Storage::delete('app/documents/'.$document->filename);
	    $title = $document->title;
	    $document->delete();
		\Artisan::call('cache:clear');
	    
	    return \Redirect::route('category',[$cat])->with('message',$title.' has been successfully deleted.');
    }
	
    public function edit(Document $document, $category, $subcategory) {
	   // dd('edit');
	    if (Cache::has('categorylists')) {
		    $categories = Cache::get('categorylists');
		} else {
		    $categories = array();
		    $categories[0] = \DB::table('categories')->where('subcategory',0)->where('section','documents')->orderBy('name')->get(['id','name']);
		    $categories[1] = \DB::table('categories')->where('subcategory',1)->where('section','documents')->orderBy('name')->get(['id','name']);
		    $categories[2] = \DB::table('categories')->where('subcategory',2)->where('section','documents')->orderBy('name')->get(['id','name']);
		    Cache::put('categorylists',$categories,120);
		}
		
	    return view('documents.edit',compact('document','categories','category','subcategory'));
    }
    
    public function save(Request $request, Document $document) {
	   // dd('save');
	    if(isset($request->document)) {
			$tmp = $request->document;
			$item = array();
			foreach($tmp as $piece) {
				$item[key($piece)] = reset($piece);
			}
			if(isset($tmp[0]['file'])) {
				$item['file'] = $tmp[0]['file'];
			}
		} else {
			$item = '';
		}
		
		if(!empty($item)) {
			if(isset($item['file'])) {
			    //echo 'is item is file';exit;
				if(!is_null($item['file']) && $item['file']->isValid()) {
					Storage::delete('documents/'.$document['category'].'/'.$document['subcategory'].'/'.$document['filename']);
					$storagePath = 'documents/'.$item['category'].'/'.$item['subcategory'];
					
					$path = $item['file']->store($storagePath);
					$filesize = ($item['file']->getClientSize()<105000)?floor($item['file']->getClientSize()/1024).'K':number_format($item['file']->getClientSize()/1048576,1).'M';
				} elseif(!is_null($item['file']) && !$item['file']->isValid()) {
					print "Error with ".$item['file']->getClientOriginalName()." (".$item['file']->getError().")";
					return;
				}
			} else {
			    umask(022);
				// no new file was uploaded.  If categories changed, move file
				$basedir =  dirname(__FILE__);
				//echo $basedir . '<br>';
				$expbasedir = explode("/",$basedir);
				
				$basepath =( '/' .$expbasedir[1]. '/' .$expbasedir[2] . '/' . $expbasedir[3]) ."/rlvitaplus/storage/app/documents/";
				//echo $basepath.$item['category'].'/'.$item['subcategory'] . '<br>';
				if (!file_exists(($basepath.$item['category'].'/'.$item['subcategory']))) 
				{
				    $dir_base = $basepath.$item['category'];
				    //echo $dir_base . '<br>';
				    if( chmod($dir_base, 0777) ) {
                                         // more code
                                         chmod($dir_base, 0755);
                                    }
				    if(is_writable($dir_base)) {
					    $new_dirpath = $basepath.$item['category'].'/'.$item['subcategory'];
						//echo $new_dirpath . '<br>';
						mkdir($new_dirpath, 0777, true);
						chmod($new_dirpath, 0777);
				    } else{
						echo "Folder Don't have write permissions!<br>";
				    }
 				
				}else{
					
				}
				
			    if($document->category_id != $item['category'] || $document->subcategory_id != $item['subcategory']) {
					\File::move(($basepath.$document->category_id.'/'.$document->subcategory_id.'/'.$document->filename), ($basepath.$item['category'].'/'.$item['subcategory'].'/'.$document->filename));
			    } 
			}
				
			$document->category_id = $item['category'];
			$document->subcategory_id = $item['subcategory'];
			$document->tertiarycategory_id = (empty($item['tertiary']))?0:$item['tertiary'];
			$document->title = $item['title'];
			$document->author_date = strtotime($item['author_date']);
			$document->author_email = $item['author_email'];
			$document->keywords = ',,'; //$item['keywords'];
			if($document->expired==1) {
				$document->expired=0;
				//$document->upload_date = time();
                                $document->upload_date = strtotime('+1 year',$document->upload_date);
				\DB::table('edit_documents')->where('id',$document->id)->delete();
			}
			if(isset($item['file']) && !is_null($item['file'])) {
				$document->filename = str_replace($storagePath.'/',"",$path);
				$document->original_filename = $item['file']->getClientOriginalName();
				$document->doc_type = strtoupper($item['file']->getClientOriginalExtension());
			}
			if(isset($item['upload_date'])) {
				$document->upload_date = strtotime("-1 year",strtotime($item['upload_date']));
			}
			$document->update();
			
			$document->document_permissions->user_type = $item['permission'];
			$document->document_permissions->update();
			
		    $solarium = new \App\Http\Factories\SolariumFactory(new \Solarium\Client);
		    $solarium->addDocument($document);
		 
			\Artisan::call('cache:clear');

			if($document->tertiarycategory_id==0) {
				return \Redirect::route('category.documents',[$document->category->slug,$document->subcategory->slug])->with('message',__('admin.documentsaved'));
			} else {
				return \Redirect::route('category.documents',[$document->category->slug,$document->subcategory->slug,$document->tertiarycategory->slug])->with('message',__('admin.documentsaved'));
			} 
		} else {
			return $this->upload();
		}
    }
	
	public function create(Request $request) {
		$input = $request->all();
		if(!empty($input)) {
			$files='';
			foreach($input['document'] as $item) {
				if($item['file']->isValid()) {
					$storagePath = 'documents/'.$item['category'].'/'.$item['subcategory'];
					$docexists = Document::where('title',$item['title'])->where('category_id',$item['category'])->where('subcategory_id',$item['subcategory'])->count();
					if($docexists) {
						$item['title'] = $item['title'].date('gm');
					}
					
					$path = $item['file']->store($storagePath);
					$filesize = ($item['file']->getClientSize()<105000)?floor($item['file']->getClientSize()/1024).'K':number_format($item['file']->getClientSize()/1048576,1).'M';
					$files.=$item['file']->getClientOriginalName().' ('.$filesize.")<br>".(($docexists)?trans('admin.fileexists'):'');
					
					
					$document=new Document;
					$document->category_id = $item['category'];
					$document->subcategory_id = $item['subcategory'];
					$document->tertiarycategory_id = (empty($item['tertiary']) || is_null($item['tertiary']))?0:$item['tertiary'];
					$document->title = $item['title'];
					$document->author_date = strtotime($item['author_date']);
					$document->filename = str_replace($storagePath.'/',"",$path);
					$document->original_filename = $item['file']->getClientOriginalName();
					$document->downloaded = 0;
					$document->author_email = $item['author_email'];
					$document->keywords = ',,'; //$item['keywords'];
					$document->doc_type = strtoupper($item['file']->getClientOriginalExtension());
					$document->upload_date = time();
					$document->description = '';
					$document->save();

					$docperm = new DocumentPermission;
					$docperm->document_id = $document->id;
					$docperm->user_type = $item['permission'];
					$docperm->save();

				    $solarium = new \App\Http\Factories\SolariumFactory(new \Solarium\Client);
				    $addres = $solarium->addDocument($document);

					\Artisan::call('cache:clear');
				} else {
					$files.="Error with ".$item['file']->getClientOriginalName()." (".$item['file']->getError().")";
				}
			}
			print trans_choice('admin.filesuccess',sizeof($input['document']));
			print "<br>".$files;
                        print "<input type=\"hidden\" class=\"upload-id\" value=\"$document->id\"></input>";
		} else {
			return $this->upload();
		}
	}
	
    /**
     * Search for document list.  False if none found
     * @param string
     *
     */
	public function search($partial) {
		if(!empty($partial)) {
			$documents = Document::where("title","like",'%'.$partial.'%')->get();
			if(!empty($documents)) {
				$list = array();
				foreach($documents as $document) {
					$list[] = array('id'=>$document->id,'title'=>$document->title,'author_date'=>date("m/y",$document->author_date),'doc_type'=>$document->doc_type);
				}
				print json_encode($list);
				die();
			}
		}
		print "false";
		die();
	}
	
	public function review() {
		if(\Auth::user()->isAdmin()) {
		    $documents = Document::where("expired",1)->whereNotIn('id',function($query) {
			    $query->select('id')->from('edit_documents');
			})->orderBy('author_email','asc')->orderBy('title','asc')->get();
		} else {
		    $documents = Document::where("author_email",\Auth::user()->email)->where("expired",1)->whereNotIn('id',function($query) {
			    $query->select('id')->from('edit_documents');
			})->orderBy('title','asc')->get();
 		}
	    
	    return view('documents.review',compact('documents'));
	}
	
	public function reviewSave(Request $request) {
		foreach($request->all() as $key=>$entry) {
			if($key!='_token') {
				$action = explode('-',$entry);
				switch($action[1]) {
					case 'renew':
						$document = Document::where('id',$action[0])->first();
						$document->upload_date = strtotime('+1 year',$document->upload_date);
                                                //$document->upload_date = time();
						$document->expired = 0;
						$document->save();
						break;
					case 'delete':
						$document = Document::where('id',$action[0])->first();
					    \DB::table('document_permissions')->where('document_id',$document->id)->delete();
					    \DB::table('downloads')->where('document_id',$document->id)->delete();
					    \DB::table('associated_documents')->where('document_id',$document->id)->delete();
					    \Storage::delete('app/documents/'.$document->filename);
					    $document->delete();
						\Artisan::call('cache:clear');
						break;
					case 'edit':
						$row = \DB::table('edit_documents')->where('id',$action[0])->first();
						if(is_null($row)) {
							\DB::table('edit_documents')->insert(['id'=>$action[0], 'created_at'=>date("Y-m-d H:i:s")]);
						}
						break;
				}
			}
		}
		return $this->review();
	}
	
	public function renew() {
		$id = \DB::table('edit_documents')->select('id','created_at')->get()->keyBy('id');
		$documents = Document::whereIn('id',\DB::table('edit_documents')->select('id')->get()->pluck('id')->toArray())->orderBy('author_email')->orderBy('title')->get();
		foreach($documents as &$document) {
			$document->flagged_on = date('m/y',strtotime($id[$document->id]->created_at));
			$author = explode('@',$document->author_email);
			$document->author = array_shift($author);
		}
		
		return view('documents.renew',compact('documents'));
	}
}
