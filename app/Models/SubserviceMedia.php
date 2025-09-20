<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubserviceMedia extends Model
{
    protected $fillable = ['subservice_id','path','url','title_fr','title_ar','sort'];

    // helper pour front: renvoyer une URL publique unique
    protected $appends = ['public_url', 'title_i18n'];

    public function getPublicUrlAttribute(): ?string {
        if ($this->url) return $this->url;
        return $this->path ? asset('storage/'.$this->path) : null;
    }

    public function getTitleI18nAttribute(): array {
        return ['fr'=>$this->title_fr, 'ar'=>$this->title_ar];
    }

    public function subservice() { return $this->belongsTo(Subservice::class); }
}
