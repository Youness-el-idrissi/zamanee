<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubservicePrice extends Model
{
    protected $fillable = ['subservice_id','label_fr','label_ar','amount_cents','currency','sort'];
    protected $casts = ['amount_cents'=>'integer'];

    protected $appends = ['label_i18n'];

    public function getLabelI18nAttribute(): array {
        return ['fr'=>$this->label_fr, 'ar'=>$this->label_ar];
    }
}
