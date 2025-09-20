<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subservice extends Model
{
    protected $fillable = [
        'service_id','service_slug','slug',
        'name_fr','name_ar',
        'short_description_fr','short_description_ar',
        'full_description_fr','full_description_ar',
        'duration_minutes','total_likes',
        'cover_image','gallery','video_url','video_file',
        'is_active'
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_active' => 'boolean',
    ];

    public function getImageUrlAttribute(): ?string
    {
        $path = $this->cover_image ?: $this->image_path; // fallback si tu changes de nom plus tard
        if (!$path) return null;
        return url(\Storage::url($path));
    }


    public function service()    { return $this->belongsTo(Service::class); }
public function media()      { return $this->hasMany(SubserviceMedia::class); }
public function eduVideos()  { return $this->hasMany(SubserviceEduVideo::class); }

    public function prices()
    {
        return $this->hasMany(\App\Models\SubservicePrice::class, 'subservice_id'); // <- sans orderBy ici
    }
    // app/Models/Subservice.php
public function reviews()
{
    return $this->belongsToMany(\App\Models\Review::class, 'review_subservice');
}

}
