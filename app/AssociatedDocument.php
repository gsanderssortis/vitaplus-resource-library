<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AssociatedDocument extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'entity_id', 'entity_table', 'document_id'
    ];
}
