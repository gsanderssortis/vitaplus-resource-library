<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Category extends Model
{
	use Sluggable;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'subcategory', 'section'
    ];
    
    public function document_category() {
	    return $this->belongsTo('App\Document','id','category_id');
    }

    public function document_subcategory() {
	    return $this->belongsTo('App\Document','id','subcategory_id');
    }

    public function document_tertiarycategory() {
	    return $this->belongsTo('App\Document','id','tertiarycategory_id');
    }

    public function event_category() {
	    return $this->belongsTo('App\Event','id','category_id');
    }

    public function event_subcategory() {
	    return $this->belongsTo('App\Event','id','subcategory_id');
    }
    
    public function education_category() {
	    return $this->belongsTo('App\Education','id','category_id');
    }

    public function education_subcategory() {
	    return $this->belongsTo('App\Education','id','subcategory_id');
    }

    public function productmanual_category() {
	    return $this->belongsTo('App\ProductManual','id','category_id');
    }

    public function productmanual_subcategory() {
	    return $this->belongsTo('App\ProductManual','id','subcategory_id');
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
                'source' => 'name'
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
