<?php

namespace App\Http\Factories;

use App\Document;
use App\Education;
use App\Webimage;
use Illuminate\Http\Request;

class SolariumFactory {
    protected $client;

    public function __construct(\Solarium\Client $client)
    {
        $this->client = $client;
    }

    public function ping()
    {
        // create a ping query
        $ping = $this->client->createPing(['handler'=>'vitaplus_db/admin/ping']);

        // execute the ping query
        try {
            $this->client->ping($ping);
            return response()->json('OK');
        } catch (\Solarium\Exception $e) {
            return response()->json('ERROR', 500);
        }
    }
    
    private function addDocumentNoFile(Document $document) {
		$update = $this->client->createUpdate();
		
		$doc = $update->createDocument();
		$doc->id = $document->id;
		$doc->title = $document->title;
		$doc->author_date = $document->author_date;
		$doc->filename = $document->original_filename;
		
		$update->addDocuments(array($doc));
		$update->addCommit();
    }
    
    public function addDocument(Document $document, $handler = 'vitaplus_db/update/extract') {
	    if(file_exists(storage_path('app/documents/'.$document->category_id.'/'.$document->subcategory_id.'/'.$document->filename))) {
		    try {
				$query = $this->client->createExtract(['handler'=>$handler]);
				$query->addFieldMapping('content', '_text_');
				$query->setUprefix('attr_');
				$query->setFile(storage_path('app/documents/'.$document->category_id.'/'.$document->subcategory_id.'/'.$document->filename));
				$query->setCommit(true);
				$query->setOmitHeader(false);
		
				// add document
				$doc = $query->createDocument();
				$doc->id = $document->id;
				$doc->title = $document->title;
				$doc->filename = $document->original_filename;
				$doc->author_date = $document->author_date;
				$query->setDocument($doc);
		
				// this executes the query and returns the result
				$result = $this->client->extract($query);
			        //dd($result);	
				return true;
			} catch(\Exception $e) {
			    $this->addDocumentNoFile($document);
			}
	    } else {
		    $this->addDocumentNoFile($document);
	    }
	    return false;
    }
    
    public function search(Request $request) {
	    $solarium = $this->searchSolr($request);
	   // dd($solarium);	    
	    return $solarium;
    }
    
    public function testQuery() {
		// search SOLR for term, return documents
	    $query = $this->client->createSelect();
	    $dismax = $query->getDisMax();
	    $dismax->setQueryFields('title^2 _text_^1');
	    $query->setQuery("cow");
	    $query->setStart(0)->setRows(env('PAGINATION'));
        $solarium = $this->client->select($query);
        
        return $solarium->count();
    }
    
    public function searchSolr(Request $request) {
	    $param = $request->query('q');
	    $sort = $request->query('sort');
	    $sortdir = $request->query('dir');
	    if(!is_null($param)) {
		    $page = (!is_null($request->query('p')))?$request->query('p'):0;
		    
			// search SOLR for term, return documents
		    $query = $this->client->createSelect();
		    
//		    $query->setQuery('%P1%', array($param));
		    $dismax = $query->getDisMax();
// 		    $dismax->setQueryFields('title^1');
		    $dismax->setQueryFields('title^2 _text_^1');
		    $query->setQuery($param);
		    $query->setStart($page)->setRows(env('PAGINATION'));
		    if(!empty($sort)) {
			    $sortdir = (empty($sortdir))?$query::SORT_DESC:(($sortdir=='asc')?$query::SORT_ASC:$query::SORT_DESC);
			    $query->addSort($sort, $sortdir);
			}
	        $solarium = $this->client->select($query);
//dd($solarium);
			$docs = array();
			$documents = collect();
			foreach($solarium as $document) {
				$docs[]=$document->id;
				$found = Document::where('id',$document->id)->first();
				if(!empty($found) && !is_null($found)) {
					$documents->push(Document::where('id',$document->id)->first());
				}
			}
//			$documents = Document::whereIn('id',$docs)->get();
			//dd($documents);
/*
			$sql = str_replace_array('?', $documents->getBindings(), $documents->toSql());
	
*/
			$resultset = (object)[
				'pages' => (int)ceil($solarium->getNumFound()/env('PAGINATION')),
				'page' => ($page==0)?1:($page/env('PAGINATION'))+1,
				'found' => $solarium->getNumFound(),
				'start' => $page,
				'q' => $param,
				'result' => $documents
			];
			
			foreach($resultset->result as $strip=>$document) {
				if($document->tertiarycategory_id!=0) {
					if(is_null($document->tertiarycategory)) {
						$document->tertiarycategory_id = 0;
						$document->save();
					}
				}
				if($document->subcategory_id!=0) {
					if(is_null($document->subcategory)) {
						$document->subcategory_id = 0;
						$document->save();
					}
				}
			}

			return $resultset;
	    }
    }

    public function searchEducation(Request $request) {
	    $param = $request->query('q');
	    if(!is_null($param)) {
			// search RL database, return education items
			$edu_both = Education::where('title','like','%'.$param.'%')->where('description','like','%'.$param.'%')->orderBy('title','asc')->get();
			$edu_title = Education::where('title','like','%'.$param.'%')->where('description','not like','%'.$param.'%')->orderBy('title','asc')->get();
			$edu_desc = Education::where('title','not like','%'.$param.'%')->where('description','like','%'.$param.'%')->orderBy('title','asc')->get();
			
			$education = $edu_both->toBase()->merge($edu_title);
			$education = $education->toBase()->merge($edu_desc);
			
			return $education;
	    }
    }

    public function searchWebsite(Request $request) {
	    $param = $request->query('q');
	    if(!is_null($param)) {
			// search VP Website, return blog posts
/*
			$ch = curl_init('https://www.vitaplus.com/api/v1.0/rl_search/'.str_replace(' ','+',$param));
			curl_setopt($ch, CURLOPT_TIMEOUT, 5);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$response = curl_exec($ch);
			curl_close($ch);
	
			$response = json_decode($response);
			
			if(isset($response->data[0])) {
				foreach($response->data[0] as &$item) {
					$item->link = "https://www.vitaplus.com/node/".$item->entity_id;
					if(!is_null($item->image)) {
						$item->image = str_replace("public://","http://www.vitaplus.com/sites/default/files/",$item->image);
					}
					if(!empty($item->summary)) {
						$item->summary = str_replace(['<p>','</p>'],['',''],$item->summary);
						$item->body="";
					} else {
						$body = explode(" ",$item->body);
						$body = array_slice($body,0,85);
						$body = implode(" ",$body);
						$body = preg_replace("/<img[^>]+\>/i", "", $body);
						$body = strip_tags($body,"<strong><p><em><br>");
						$item->body = str_replace(['/sites/'],['https://www.vitaplus.com/sites/'],$body)."...</p>";
					}
				}
			}
			
			return $response;
*/

			// search VP Website, return blog posts
			$ch = curl_init('https://www.vitaplus.com/wp-json/wp/v2/posts?per_page=30&page=1&search='.str_replace(' ','+',$param));
		        // $ch = curl_init('https://vitapluscom.wpengine.com/wp-json/wp/v2/posts?per_page=30&page=1&search='.str_replace(' ','+',$param));	
                        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
			curl_setopt($ch,CURLOPT_HEADER, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                             'Authorization: Basic '.base64_encode('resourcelibrary:VvEDPs%3Miq1lQYJGnri!eC%')
			));
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$response = curl_exec($ch);
			curl_close($ch);
		
			$postresults = explode("\r\n",$response);
                        //dd($postresults);
			foreach($postresults as $result) {
				if(strpos($result,"x-wp-total:")!==false) {
					$total = str_replace("x-wp-total: ","",$result);
				}
			}
			//dd($total);
			$posts = json_decode(end($postresults));
			if(isset($posts->code) && $posts->code=="rest_not_logged_in") {
				return (object)['count'=>0,'data'=>[]];
			}
			//dd($posts);
			
			foreach($posts as &$post) {
				$post->created = strtotime($post->date);
				$post->title = html_entity_decode($post->title->rendered);
				if($post->featured_media!=0) {
					$stored = Webimage::where('id',$post->featured_media)->first();
						if(!is_null($stored)) {
							$post->image = $stored->source;
						} else {
						$ch = curl_init('https://www.vitaplus.com/wp-json/wp/v2/media/'.$post->featured_media);
                                               //  $ch = curl_init('https://vitapluscom.wpengine.com/wp-json/wp/v2/media/'.$post->featured_media);
						curl_setopt($ch, CURLOPT_TIMEOUT, 5);
						curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
						curl_setopt($ch, CURLOPT_HTTPHEADER, array(
						    'Authorization: Basic '.base64_encode('resourcelibrary:VvEDPs%3Miq1lQYJGnri!eC%')
						));
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
						$response = curl_exec($ch);
						curl_close($ch);
			
						$image = json_decode($response);
						if(is_object($image)) {
							try {
								if(isset($image->source_url)) {
									$post->image = $image->source_url;
									if(isset($image->id) && isset($image->source_url)) {
										Webimage::create([
											'id'=>$image->id,
											'source'=>$image->source_url
										]);
									}
								}
							} catch(\Exception $e) {
								//dd($e,$image,$post);
							}
						}
					}
				} else {
					$post->image = null;
				}
				if(!empty($post->excerpt)) {
					$summary = str_replace(['<p>','</p>'],['',''],$post->excerpt->rendered);
					$summary = preg_replace("/<img[^>]+\>/i", "", $summary);
					$post->summary = $summary;
					$post->body="";
				} else {
					$body = explode(" ",$post->content->rendered);
					$body = array_slice($body,0,85);
					$body = implode(" ",$body);
					$body = preg_replace("/<img[^>]+\>/i", "", $body);
					$body = strip_tags($body,"<strong><p><em><br>");
					$post->summary="";
					$post->body = $body."...";
				}
			}
                        //dd($total);
			//dd($posts);
			
			return (object)['count'=>$total,'data'=>$posts];
	    }
    }    
    
    public function testsearchWebsite(Request $request) {
            $param = $request->query('q');
            if(!is_null($param)) {
						// search VP Website, return blog posts
                       // $ch = curl_init('https://www.vitaplus.com/wp-json/wp/v2/posts?per_page=30&page=1&search='.str_replace(' ','+',$param));
                         $ch = curl_init('https://vitapluscom.wpengine.com/wp-json/wp/v2/posts?per_page=30&page=1&search='.str_replace(' ','+',$param));
                        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
                        curl_setopt($ch,CURLOPT_HEADER, 1);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                             'Authorization: Basic '.base64_encode('resourcelibrary:VvEDPs%3Miq1lQYJGnri!eC%')
                        ));
                        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        $response = curl_exec($ch);
                        curl_close($ch);

                        $postresults = explode("\r\n",$response);
                        //dd($postresults);
                        foreach($postresults as $result) {
                                if(strpos($result,"total:")!==false) {
                                        $total = str_replace("x-wp-total: ","",$result);
                                }
                        }
                        //dd($total);
                        $posts = json_decode(end($postresults));
                        if(isset($posts->code) && $posts->code=="rest_not_logged_in") {
                                return (object)['count'=>0,'data'=>[]];
                        }
                        //dd($posts);
			foreach($posts as &$post) {
                                $post->created = strtotime($post->date);
                                $post->title = html_entity_decode($post->title->rendered);
                                if($post->featured_media!=0) {
                                        $stored = Webimage::where('id',$post->featured_media)->first();
                                                if(!is_null($stored)) {
                                                        $post->image = $stored->source;
                                                } else {
                                               // $ch = curl_init('https://www.vitaplus.com/wp-json/wp/v2/media/'.$post->featured_media);
                                                 $ch = curl_init('https://vitapluscom.wpengine.com/wp-json/wp/v2/media/'.$post->featured_media);
                                                curl_setopt($ch, CURLOPT_TIMEOUT, 5);
                                                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
                                                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                                                    'Authorization: Basic '.base64_encode('resourcelibrary:VvEDPs%3Miq1lQYJGnri!eC%')
                                                ));
                                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                                $response = curl_exec($ch);
                                                curl_close($ch);

                                                $image = json_decode($response);
                                                if(is_object($image)) {
														try {
                                                                if(isset($image->source_url)) {
                                                                        $post->image = $image->source_url;
                                                                        if(isset($image->id) && isset($image->source_url)) {
                                                                                Webimage::create([
                                                                                        'id'=>$image->id,
                                                                                        'source'=>$image->source_url
                                                                                ]);
                                                                        }
                                                                }
                                                        } catch(\Exception $e) {
                                                                //dd($e,$image,$post);
                                                        }
                                                }
                                        }
                                } else {
                                        $post->image = null;
                                }
                                if(!empty($post->excerpt)) {
                                        $summary = str_replace(['<p>','</p>'],['',''],$post->excerpt->rendered);
                                        $summary = preg_replace("/<img[^>]+\>/i", "", $summary);
                                        $post->summary = $summary;
                                        $post->body="";
                                } else {
                                        $body = explode(" ",$post->content->rendered);
                                        $body = array_slice($body,0,85);
                                        $body = implode(" ",$body);
                                        $body = preg_replace("/<img[^>]+\>/i", "", $body);
                                        $body = strip_tags($body,"<strong><p><em><br>");
										$post->summary="";
                                        $post->body = $body."...";
                                }
                        }
                        //dd($total);
                        //dd($posts);

                        return (object)['count'=>$total,'data'=>$posts];
            }
    }
 
}
