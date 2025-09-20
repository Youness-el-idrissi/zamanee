<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubserviceEduVideo extends Model
{
    protected $fillable = [
        'subservice_id','topic','title_fr','title_ar',
        'description_fr','description_ar','video_url','sort'
    ];

    protected $appends = ['title_i18n','description_i18n'];

    public function getTitleI18nAttribute(): array {
        return ['fr'=>$this->title_fr, 'ar'=>$this->title_ar];
    }

    public function getDescriptionI18nAttribute(): array {
        return ['fr'=>$this->description_fr, 'ar'=>$this->description_ar];
    }
}
