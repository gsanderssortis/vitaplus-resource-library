<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        
        \View::share('menu',$this->getMenu());
    }
    
    protected function getMenu() {
	    $menu = \DB::table('categories')->where('section','documents')->where("subcategory",0)->orderBy('weight','asc')->get();
	    
	    return $menu;
    }

	protected function getUserTypeName($user_type) {
		switch(strtolower($user_type)) {
			case 'admin': return 'Administrator'; break;
			case 'employ': return 'Employee'; break;
			case 'dealer': return 'Dealer'; break;
			case 'prod': return 'Producer'; break;
			case 'ing': return 'Industry'; break;
		}
	}
	protected function safeField($data,$folder) {
		if($folder) {
			$data=str_replace(["\\","'","\""],["\\\\","\'","\\\""],$data);
			$data=htmlspecialchars($data);
		} else {
			$data=htmlspecialchars($data);
			$data=strtolower(str_replace([" ","\\","'","\"",",","/","&",";",":"],["_","","","","","","","",""],$data));
		}
		return $data;
	}
	protected function getCategoryName($id) {
		return \DB::table('categories')->where('id',$id)->value('name');
	}
	protected function getFolderName($id) {
		return "app/documents/".str_replace(" ","",\DB::table('categories')->where('id',$id)->value('name'));
	}
	protected function getContentType($filename) {
		$mime='text/plain';
		switch(strtolower(substr(strrchr($filename,'.'),1)))
		{
			case 'pdf': $mime = 'application/pdf'; break;
			case 'xls': 
			case 'xla': 
			case 'xlsx': $mime = 'application/excel'; break;
			case 'doc': 
			case 'dot': 
			case 'dotx': 
			case 'docx': $mime = 'application/msword'; break;
			case 'ppt': 
			case 'pptx': $mime = 'application/powerpoint'; break;
			case 'mp3': $mime = 'audio/mpeg3'; break;
			case 'wav': $mime = 'audio/wav'; break;
			case 'zip': $mime = 'application/zip'; break;
			case 'jpeg':
			case 'jpg': $mime = 'image/jpg'; break;
			case 'gif': $mime = 'image/gif'; break;
			case 'png': $mime = 'image/png'; break;
			case 'txt': $mime = 'text/plain'; break;
			case 'csv': $mime = 'text/csv'; break;
			default: $mime = 'application/octet-stream';
		}
		return $mime;
	}
}
