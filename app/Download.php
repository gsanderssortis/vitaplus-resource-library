<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Downloads extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'document_id', 'dldate', 'created_at'
    ];
}
