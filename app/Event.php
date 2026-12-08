<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'category_id', 'subcategory_id', 'title', 'event_date'
    ];

    public function documents() {
    	return $this->hasManyThrough('App\Document','App\AssociatedDocument','entity_id','id','id','document_id');
    } 
    
    public function category() {
	    return $this->hasOne('App\Category','id','category_id');
    }
    
    public function subcategory() {
	    return $this->hasOne('App\Category','id','subcategory_id');
    }
}
