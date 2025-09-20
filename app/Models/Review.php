<?php

// app/Models/Review.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'service_id','user_id','rating','title','body','photos','status',
        'first_name','last_name','phone',
    ];

    protected $casts = [
        'photos' => 'array',
    ];

    public function service()   { return $this->belongsTo(Service::class); }
    public function user()      { return $this->belongsTo(User::class); }
    public function subservices(){ return $this->belongsToMany(Subservice::class, 'review_subservice'); }
}
