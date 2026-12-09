<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    protected $table = 'children';
    protected $primaryKey = 'childID';
    public $timestamps = false;

    protected $fillable = [
        'parentID',
        'name',
        'myKadNumber',
        'dateOfBirth',
        'gender',
        'communicationLevel',
        'favouriteItem',
    ];
}
