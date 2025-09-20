<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $appends = ['url_full'];

    public function getUrlFullAttribute()
    {
        return url(Storage::url($this->path));
        // ex: http://127.0.0.1:8000/storage/subservices/xyz.jpg
    }
}
