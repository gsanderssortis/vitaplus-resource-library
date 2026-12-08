<?php

namespace App\Http\Factories;

use App\User;
use App\Document;

class DocumentFactory
{
    protected $validationRepo;
    protected $mailer;

    public function __construct()
    {
    }

    public function sendExpiredMail(User $user)
    {
	    $link = config('app.url');
	    
	    $count = $user->documents()->where('expired',1)->whereNotIn('id',function($query) {
			    $query->select('id')->from('edit_documents');
			})->count();
	    
	    if($count>0) {
	       \Mail::to($user->email)->send(new \App\Mail\DocumentExpire($link, $count));
	    }
    }

    public function sendExpiredAdminMail($users)
    {
	    $link = config('app.url');
	    
        \Mail::to(env('ADMIN_EMAIL'))->send(new \App\Mail\AdminDocumentExpire($link, $users));
        \Mail::to(env('ADMIN2_EMAIL'))->send(new \App\Mail\AdminDocumentExpire($link, $users));
        //\Mail::to('dfrancis@sortismarketing.com')->send(new \App\Mail\AdminDocumentExpire($link, $users));
    }

    public function expireDocuments()
    {
	    Document::where('upload_date','<',strtotime('-1 year',time()))->where('expired',0)->update(['expired'=>1]);
    }

    public function usersWithExpiredDocuments()
    {
	    $list = Document::where('expired',1)->whereNotIn('id',function($query) {
			    $query->select('id')->from('edit_documents');
			})->get(['author_email'])->pluck('author_email')->toArray();
	    $users = User::whereIn('email',$list)->get();
	    
        return $users;
    }
    
    public function sendEditAdminMail() {
	    $link = route('document.renew');

	    $edits = \DB::table('edit_documents')->select('id')->get()->pluck('id')->toArray();
	    $users = User::get();
	    
	    if(!empty($edits) && !is_null($edits)) {
	        \Mail::to(env('ADMIN_EMAIL'))->send(new \App\Mail\AdminDocumentEdit($link, $users, $edits));
	    }
        //\Mail::to('dfrancis@sortismarketing.com')->send(new \App\Mail\AdminDocumentEdit($link, $users, $edits));
    }
}