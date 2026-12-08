<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Document extends Model
{
	use Sluggable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'category_id', 'subcategory_id', 'tertiarycategory_id', 'title', 'filename', 'original_filename', 'author_date', 'author_email', 'upload_date', 'keywords','doc_type','description', 'expired', 'downloaded'
    ];

    public function document_permissions() {
    	return $this->hasOne('App\DocumentPermission');
    }

    public function downloads() {
    	return $this->hasMany('App\Download');
    }
    
    public function category() {
	    return $this->hasOne('App\Category','id','category_id');
    }
    
    public function subcategory() {
	    return $this->hasOne('App\Category','id','subcategory_id');
    }

    public function tertiarycategory() {
	    return $this->hasOne('App\Category','id','tertiarycategory_id');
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
