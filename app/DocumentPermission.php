<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocumentPermission extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'document_id', 'user_type'
    ];
}
