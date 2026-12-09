<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunicationLog extends Model
{
    protected $table = 'communication_logs';
    protected $primaryKey = 'logID';
    public $timestamps = false;

    protected $fillable = [
        'childID',
        'itemID',
        'timestamp',
    ];
}
