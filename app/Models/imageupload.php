<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class imageupload extends Model
{
    //
    protected $table = 'imageuploads';
    protected $fillable = ['title', 'image_path'];
}
