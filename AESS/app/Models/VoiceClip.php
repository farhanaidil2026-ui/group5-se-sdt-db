<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoiceClip extends Model
{
    protected $table = 'voice_clips';
    protected $primaryKey = 'clipID';

    protected $fillable = [
        'childID',
        'itemID',
        'audioPath',
        'duration',
    ];
}
