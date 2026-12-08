<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Education extends Model
{
		use Sluggable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'category_id', 'subcategory_id', 'title', 'embed', 'description', 'author_email', 'author_date', 'section', 'viewed'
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

    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
    public function sluggable()
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
