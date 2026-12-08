<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Filesystem\Filesystem;

use App\ImportDocument;
use App\Category;
use App\Document;
use App\Download;
use App\DocumentPermission;
use App\ImportEducation;
use App\Education;
use App\Event;
use App\AssociatedDocument;
use App\User;
use App\Login;

class ImportController extends Controller
{
	public function checkDocuments() {
		$docs = Document::get();
		$count = 0;
		$deleted = 0;
		foreach($docs as $doc) {
			$tempPath = 'rl/';
			try {
				$storagePath = 'documents/'.$doc['category_id'].'/'.$doc['subcategory_id'].'/';
			} catch(\Exception $e) {
				dd($doc);
			}
			
			if(!Storage::exists($storagePath.$doc->filename)) {
				$olddoc = DB::connection('rl')->table('documents')->where('title',$doc->title)->first();
				if(!empty($olddoc) && !is_null($olddoc)) {
					print $doc->title." (".$doc->category->name.(($doc->subcategory_id>0)?', '.$doc->subcategory->name:'').(($doc->tertiarycategory_id>0)?', '.$doc->tertiarycategory->name:'').")<br>";
					$count++;
				} else {
				    \DB::table('document_permissions')->where('document_id',$doc->id)->delete();
				    \DB::table('downloads')->where('document_id',$doc->id)->delete();
				    \DB::table('associated_documents')->where('document_id',$doc->id)->delete();
				    $doc->delete();
					$deleted++;
				}
			}
		}
		\Artisan::call('cache:clear');
		print "<p>Found $count Documents.</p>";
		print "<p>Deleted $deleted Documents.</p>";
		$this->printLinks();
	}

	public function updateDocuments($mode = 'wet') {
		$willupdate = [];
		$willcreate = [];
		$nofile = [];
		$docs = DB::connection('rl')->table('documents')->where('filename','not like','%mp3')->where('filename','not like','%MP3')->where('section',0)->whereNotIn('documents_id',[1773,1674,1749,1218,2343,1677,2342,227,2609,2737,2115,2765,1649,2118,1730,1648,2713,1647,2231,2719,2710,2717,1615,1804,1606,1604,2126,1759,1728,1769,1762,1697,1743,2725,2513,2277,2278,2279,2280,1756,1215,2784,2617,1750,933,1608,1049,1765,2738,2245,1217,1204,1205,1617,1619,1246,1257,1259,2704,1554,1555,1776,1577,1582,1590,1592,1751,1694,1774,1896,2747,1811,2793,1898,1899,1909,2090,2095,2107,2138,2139,2151,2305,2299,2705,2322,2207,2215,2223,2224,2363,2838,2694,2803,2806,2825])->get();
		$count = 0;
		foreach($docs as $doc) {
			$newdoc = Document::where('title',$doc->title)->where('updated_at','<','2019-04-07 0:00:00')->first();

			if(!empty($newdoc) && !is_null($newdoc)) {
				$storagePath = 'documents/'.$newdoc->category_id.'/'.$newdoc->subcategory_id.'/';
				$tempPath = 'vpnet/documents/'.$doc->bus_unit.'/';

				if(Storage::exists($tempPath.$doc->filename)) {
					$count++;
					if($mode!='dry') {
						if(Storage::exists($storagePath.$newdoc->filename)) {
							print "-";
							Storage::delete($storagePath.$newdoc->filename);
						}
						$ext = explode('.',$doc->filename);
						//dd('storing '.$storagePath.uniqid('',true).'.'.end($ext));
						$newfilename = uniqid('',true).'.'.end($ext);
						Storage::copy($tempPath.$doc->filename,$storagePath.$newfilename);
						$newdoc->filename = $newfilename;
						$newdoc->author_date = (strtotime($doc->author_date)<0)?strtotime($doc->upload_date):strtotime($doc->author_date);
						$newdoc->original_filename = $doc->filename;
						$newdoc->save();
					}
					
					$willupdate[] = str_replace(","," ",$doc->title).','.$doc->bus_unit.','.$doc->category.','.str_replace(","," ",$doc->filename).','.date('m-d-Y',strtotime($doc->author_date));
				    //$solarium = new \App\Http\Factories\SolariumFactory(new \Solarium\Client);
					//$solarium->addDocument($doc);
					print "+";
					if($count%10==0) {
					    flush();
					    //ob_flush();
					}
					if($count%50==0) {
						print "<br>";
					}
				} else {
					$nofile[] = str_replace(","," ",$doc->title).','.$doc->bus_unit.','.$doc->category.','.str_replace(","," ",$doc->filename).','.date('m-d-Y',strtotime($doc->author_date));
				}
			} else {
 				$willcreate[] = str_replace(","," ",$doc->title).','.$doc->bus_unit.','.$doc->category.','.str_replace(","," ",$doc->filename).','.date('m-d-Y',strtotime($doc->author_date));
// 				$willcreate[] = $doc->documents_id.','.str_replace(","," ",$doc->filename).','.$doc->author_date;			
 			}
			//if($count==10) break;
		}
/*
		print "<h2>Documents to create</h2>";
		foreach($willcreate as $file) {
			print "<div>$file</div>";
		}
		print "<h2>Documents without file</h2>";
		foreach($nofile as $file) {
			print "<div>$file</div>";
		}
		print "<h2>Documents to update</h2>";
		foreach($willupdate as $file) {
			print "<div>$file</div>";
		}
*/
		print "<p>Updated $count Documents.</p>";
		\Artisan::call('cache:clear');
		$this->printLinks();
	}

	public function updateDocumentAuthor($mode = 'wet') {
		$willupdate = [];
		$nofile = [];
		$docs = DB::connection('rl')->table('documents')->where('filename','not like','%mp3')->where('filename','not like','%MP3')->where('section',0)->whereNotIn('documents_id',[1773,1674,1749,1218,2343,1677,2342,227,2609,2737,2115,2765,1649,2118,1730,1648,2713,1647,2231,2719,2710,2717,1615,1804,1606,1604,2126,1759,1728,1769,1762,1697,1743,2725,2513,2277,2278,2279,2280,1756,1215,2784,2617,1750,933,1608,1049,1765,2738,2245,1217,1204,1205,1617,1619,1246,1257,1259,2704,1554,1555,1776,1577,1582,1590,1592,1751,1694,1774,1896,2747,1811,2793,1898,1899,1909,2090,2095,2107,2138,2139,2151,2305,2299,2705,2322,2207,2215,2223,2224,2363,2838,2694,2803,2806,2825])->get();
		$count = 0;
		foreach($docs as $doc) {
			$newdoc = Document::where('title',$doc->title)->first(); //->where('updated_at','<','2019-04-01 0:00:00')->first();

			if(!empty($newdoc) && !is_null($newdoc)) {
				if($doc->author_email != $newdoc->author_email) {
					$count++;
					if($mode!='dry') {
						$newdoc->author_email = $doc->author_email;
						//$newdoc->author_date = (strtotime($doc->author_date)<0)?strtotime($doc->upload_date):strtotime($doc->author_date);
						$newdoc->save();
					}
					
					$willupdate[] = str_replace(","," ",$newdoc->title).','.$doc->author_date.','.$newdoc->author_email.','.$doc->author_email;
				    //$solarium = new \App\Http\Factories\SolariumFactory(new \Solarium\Client);
					//$solarium->addDocument($doc);
					print "+";
					if($count%10==0) {
					    flush();
					    //ob_flush();
					}
					if($count%50==0) {
						print "<br>";
					}
				}
			}
		}
		//if($mode=="dry") {
			print "<h2>Documents to update</h2>";
			foreach($willupdate as $file) {
				print "<div>$file</div>";
			}
		//}

		print "<p>Updated $count Documents.</p>";
		\Artisan::call('cache:clear');
		$this->printLinks();
	}

	public function updateDocumentUpload($mode = 'wet') {
		$willupdate = [];
		$nofile = [];
		$docs = DB::connection('rl')->table('documents')->where('filename','not like','%mp3')->where('filename','not like','%MP3')->where('section',0)->whereNotIn('documents_id',[1773,1674,1749,1218,2343,1677,2342,227,2609,2737,2115,2765,1649,2118,1730,1648,2713,1647,2231,2719,2710,2717,1615,1804,1606,1604,2126,1759,1728,1769,1762,1697,1743,2725,2513,2277,2278,2279,2280,1756,1215,2784,2617,1750,933,1608,1049,1765,2738,2245,1217,1204,1205,1617,1619,1246,1257,1259,2704,1554,1555,1776,1577,1582,1590,1592,1751,1694,1774,1896,2747,1811,2793,1898,1899,1909,2090,2095,2107,2138,2139,2151,2305,2299,2705,2322,2207,2215,2223,2224,2363,2838,2694,2803,2806,2825])->get();
		$count = 0;
		foreach($docs as $doc) {
			$newdoc = Document::where('title',$doc->title)->first(); //->where('updated_at','<','2019-04-01 0:00:00')->first();

			if(!empty($newdoc) && !is_null($newdoc)) {
				if(strtotime($doc->upload_date) != $newdoc->upload_date && strtotime($doc->upload_date) > $newdoc->upload_date) {
					if($mode!='dry') {
						$count++;
						$newdoc->upload_date = strtotime($doc->upload_date);
						$newdoc->expired = 0;
						$newdoc->save();
						
						\DB::table('edit_documents')->where('id',$newdoc->id)->delete();
						$willupdate[] = str_replace(","," ",$newdoc->title).','.$doc->author_date.','.date('m/d/Y',$newdoc->upload_date).','.date('m/d/Y',strtotime($doc->upload_date));
					}
					
				    //$solarium = new \App\Http\Factories\SolariumFactory(new \Solarium\Client);
					//$solarium->addDocument($doc);
					print "+";
					if($count%10==0) {
					    flush();
					    //ob_flush();
					}
					if($count%50==0) {
						print "<br>";
					}
				}
			}
		}
		//if($mode=="dry") {
			print "<h2>Documents to update</h2>";
			foreach($willupdate as $file) {
				print "<div>$file</div>";
			}
		//}

		print "<p>Updated $count Documents.</p>";
		\Artisan::call('cache:clear');
		$this->printLinks();
	}
	
	public function documents() {
		// To import: documents, document_edit, downloads, file_permissions
		
		$map = ImportDocument::select('id','old_id','new_id','category','subcategory','tertiarycategory')->get()->keyBy('old_id');

		//DB::table('downloads')->delete();
		//DB::table('document_permissions')->delete();
		//DB::table('documents')->delete();
		$file = new Filesystem;
		//$file->cleanDirectory('storage/app/documents');

		$created = 0;
		$notfound = [];
		$map->each(function($item, $key) use (&$created,&$notfound) {
			$doc = DB::connection('rl')->table('documents')->where('documents_id',$item->old_id)->where('section',0)->first();
			
			if(!is_null($doc)) {
				$tempPath = 'vpnet/documents/'.$doc->bus_unit.'/';
				$storagePath = 'documents/'.$item['category'].'/'.$item['subcategory'].'/';	
				$filename = uniqid('',true).'.'.File::extension($tempPath.$doc->filename);
				
				if(Storage::exists($tempPath.$doc->filename)) {
					Storage::copy($tempPath.$doc->filename,$storagePath.$filename);
		
					$document=Document::create([
						'category_id' => $item->category,
						'subcategory_id' => $item->subcategory,
						'tertiarycategory_id' => $item->tertiarycategory,
						'title' => $doc->title,
						'author_date' => strtotime(($doc->author_date=='0000-00-00')?$doc->upload_date:$doc->author_date),
						'filename' => $filename,
						'original_filename' => $doc->filename,
						'downloaded' => $doc->downloaded,
						'author_email' => $doc->author_email,
						'upload_date' => strtotime($doc->upload_date),
						'keywords' => $doc->keywords,
						'doc_type' => $doc->doc_type,
						'description' => (is_null($doc->description))?'':$doc->description 
					]);
					
					ImportDocument::where('id',$item->id)->update(['new_id'=>$document->id]);
					
					$downloads = DB::connection('rl')->table('downloads')->where('file_id',$doc->documents_id)->where('tablename','documents')->get();
					foreach($downloads as $download) {
					    DB::table('downloads')->insert(['document_id' => $document->id, 'dldate' => strtotime($download->dldate), 'created_at'=>date("Y-m-d H:i:s")]);
					}
					
					DocumentPermission::create([
						'document_id' => $document->id,
						'user_type' => 'All'
					]);

				    $solarium = new \App\Http\Factories\SolariumFactory(new \Solarium\Client);
				    $addres = $solarium->addDocument($document);
					
					$created++;
				} else { $notfound[] = $tempPath.$doc->filename; }
			}
			
		});
		
		print "<h2>Physical file not found:</h2>";
		foreach($notfound as $file) {
			print "<div>$file</div>";
		}
		print "<p>Files created: $created</p>";

		print "<p>Imported Documents.</p>";
		$this->printLinks();
	}
	
	public function education() {
		$map = ImportEducation::select('id','old_id','new_id','category','subcategory')->get()->keyBy('old_id');

		AssociatedDocument::where('entity_table','education')->delete();
		DB::table('education')->delete();
		$map->each(function($item, $key) {
			$rledu = DB::connection('rl')->table('webinars')->where('id',$item->old_id)->first();
			
			if(!is_null($rledu)) {
				$edu = Education::create([
					'category_id' => $item->category,
					'subcategory_id' => $item->subcategory,
					'title' => $rledu->title,
					'embed' => htmlspecialchars($rledu->embed),
					'description' => (is_null($rledu->description))?'':$rledu->description,
					'author_email' => $rledu->author_email,
					'author_date' => strtotime(($rledu->author_date=='0000-00-00')?$rledu->upload_date:$rledu->author_date),
					'viewed' => $rledu->viewed,
					'keywords' => $rledu->keywords,
					'section' => strtolower($rledu->section).(($rledu->section=='Video')?'s':'')
				]);
				ImportEducation::where('id',$item->id)->update(['new_id'=>$edu->id]);
				
				$files = DB::connection('rl')->table('file_link')->where('owner_table','webinars')->where('owner_id',$item->old_id)->get();
				foreach($files as $file) {
					$doc = ImportDocument::where('old_id',$file->file_id)->first();
					if(!is_null($doc)) {
						AssociatedDocument::create([
							'entity_id'=>$edu->id,
							'entity_table'=>'education',
							'document_id'=>$doc->new_id
						]);
					}
				}
			}
		});
		
		print "<p>Items: ".Education::get()->count()."</p>";

		print "<p>Imported Education.</p>";
		$this->printLinks();
	}
	
	public function events() {
		
	}

	public function users() {
		$users = DB::connection('rl')->table('users')->get();
		
		DB::table('logins')->delete();
		DB::table('users')->delete();
		foreach($users as $user) {
			$newuser = User::create([
	            'fname' => $user->fname,
	            'lname' => $user->lname,
	            'company' => $user->company,
	            'email' => $user->email,
	            'password' => bcrypt('vitaplus'),
	            'answer1' => $user->answer1,
	            'answer2' => $user->answer2,
	            'user_type' => $user->user_type,
	            'logins' => $user->logins,
	            'validated' => $user->validated,
	            'approved' => $user->approved,
	            'login_date' => $user->login_date,
	            'notified_date' => $user->notified_date
			]);
			
			$logins = DB::connection('rl')->table('logins')->where('user_id',$user->users_id)->get();
			foreach($logins as $login) {
				Login::create([
					'user_id'=>$newuser->id,
					'login'=>strtotime($login->login)
				]);
			}
		}
		print "<p>Users: ".User::get()->count()."</p>";

		print "<p>Imported Users.</p>";
		$this->printLinks();
	}
	
	public function documentCategories() {
		ini_set("auto_detect_line_endings", true);
		//$contents = \Storage::get('documents.csv');
		
		$handle = fopen('../storage/app/documents.csv', "r");
		$header = true;
		
		//Category::where('section','documents')->delete();
		ImportDocument::truncate();
		
		while(($csvLine=fgetcsv($handle))!==false) {
			$added = [];
			$notfound = [];
			if(!empty($csvLine[1])) {
				if(!empty($csvLine[0])) {
					$old = DB::connection('rl')->table('documents')->where('documents_id',$csvLine[0])->first();
				} else {
					$old = DB::connection('rl')->table('documents')->where('title',$csvLine[1])->first();
				}
				if(!empty($old)) {
					$cat = Category::where('name',$csvLine[2])->where('subcategory',0)->where('section','documents')->first();
					if(is_null($cat)) {
						$added[] = $csvLine[2].' (main)';
						$cat = Category::create([
							'name'=>$csvLine[2],
							'section'=>'documents',
							'subcategory'=>0
						]);
					}
					if(!empty($csvLine[3])) {
						$subcat = Category::where('name',$csvLine[3])->where('subcategory',1)->where('section','documents')->first();
						if(is_null($subcat)) {
							$added[] = $csvLine[3].' (sub)';
							$subcat = Category::create([
								'name'=>$csvLine[3],
								'section'=>'documents',
								'subcategory'=>1
							]);
						}
					} else { unset($subcat); }
					if(!empty($csvLine[4])) {
						$tertiary = Category::where('name',$csvLine[4])->where('subcategory',2)->where('section','documents')->first();
						if(is_null($tertiary)) {
							$added[] = $csvLine[4].' (tertiary)';
							$tertiary = Category::create([
								'name'=>$csvLine[4],
								'section'=>'documents',
								'subcategory'=>2
							]);
						}
					} else { unset($tertiary); }
					ImportDocument::create([
						'old_id' => $old->documents_id,
						'new_id' => 0,
						'name' => '',
						'category' => $cat->id,
						'subcategory' => (isset($subcat))?$subcat->id:0,
						'tertiarycategory' => (isset($tertiary))?$tertiary->id:0,
					]);
					unset($cat);
				} else { $notfound[] = $csvLine[1]; }
				unset($old);
			} else { dd('title not found'); }
		}
		print "<h2>Added Categories</h2>";
		foreach($added as $file) {
			print "<div>$file</div>";
		}
		print "<h2>Documents not found</h2>";
		foreach($notfound as $file) {
			print "<div>$file</div>";
		}
		
		fclose($handle);
		
		print "<p>Imported Document Categories.</p>";
		$this->printLinks();
	}
	
	public function educationCategories() {
		ini_set("auto_detect_line_endings", true);
		//$contents = \Storage::get('documents.csv');
		
		$handle = fopen('../storage/app/education.csv', "r");
		$header = true;
		
		Category::where('section','education')->delete();
		ImportEducation::truncate();

		while(($csvLine=fgetcsv($handle))!==false) {
			if(!empty($csvLine[0])) {
				$old = DB::connection('rl')->table('webinars')->where('id',$csvLine[0])->first();
				if(!empty($old)) {
					$cat = Category::where('name',$csvLine[1])->where('subcategory',0)->where('section','education')->first();
					if(is_null($cat)) {
						$cat = Category::create([
							'name'=>$csvLine[1],
							'section'=>'education',
							'subcategory'=>0
						]);
					}
					if(!empty($csvLine[2])) {
						$subcat = Category::where('name',$csvLine[2])->where('subcategory',1)->where('section','education')->first();
						if(is_null($subcat)) {
							$subcat = Category::create([
								'name'=>$csvLine[2],
								'section'=>'education',
								'subcategory'=>1
							]);
						}
					} else { unset($subcat); }
					ImportEducation::create([
						'old_id' => $old->id,
						'new_id' => 0,
						'category' => $cat->id,
						'subcategory' => (isset($subcat))?$subcat->id:0
					]);
					unset($cat);
				}
				unset($old);
			}
		}
		
		fclose($handle);
		
		print "<p>Imported Education Categories.</p>";
		$this->printLinks();
	}
	
	public function printLinks() {
		print '<p><a href="/import/document/categories">Import Document Categories</a></p>';
		print '<p><a href="/import/documents">Import Documents</a></p>';
		print '<p><a href="/import/update-documents">Update Documents</a></p>';
		print '<p><a href="/import/update-documents/dry">Update Documents (dry run)</a></p>';
		print '<p><a href="/import/update-document-author">Update Document Authors</a></p>';
		print '<p><a href="/import/update-document-author/dry">Update Document Authors (dry run)</a></p>';
		print '<p><a href="/import/update-document-upload">Update Document Upload Date</a></p>';
		print '<p><a href="/import/update-document-upload/dry">Update Document Upload Date (dry run)</a></p>';
		print '<p><a href="/import/check-documents">Check For Missing Documents</a></p>';
		print '<p>&nbsp;</p>';
		print '<p><a href="/import/education/categories">Import Education Categories</a></p>';
		print '<p><a href="/import/education">Import Education</a></p>';
		print '<p>&nbsp;</p>';
		print '<p><a href="/import/users">Import Users</a></p>';
	}
}
