<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Service.php
class Service extends Model
{
    protected $fillable = [
        'slug','name_fr','name_ar','description_fr','description_ar',
        'icon','video_url','is_active','cover_image','video_file','gallery',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'gallery'   => 'array',   // exige JSON côté base (ou stockera du JSON dans TEXT)
    ];
    public function subservices()
{
    return $this->hasMany(Subservice::class, 'service_id');
}
public function reviews() { return $this->hasMany(\App\Models\Review::class); }

public function approvedReviews() { return $this->reviews()->where('status','approved'); }

}


