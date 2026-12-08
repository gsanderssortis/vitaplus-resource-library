<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ImportDocument extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'old_id', 'new_id', 'name', 'category', 'subcategory', 'tertiarycategory'
    ];
}
