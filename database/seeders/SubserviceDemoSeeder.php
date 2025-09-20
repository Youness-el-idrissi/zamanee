<?php
// database/seeders/SubserviceDemoSeeder.php
namespace Database\Seeders;

use App\Models\Service;
use App\Models\Subservice;
use App\Models\SubserviceMedia;
use App\Models\SubservicePrice;
use App\Models\SubserviceEduVideo;
use Illuminate\Database\Seeder;

class SubserviceDemoSeeder extends Seeder
{
    public function run(): void
    {
        $service = Service::firstOrCreate(
            ['slug'=>'spa'],
            ['name_fr'=>'Spa','name_ar'=>'سبا','description_fr'=>'Nos rituels spa','is_active'=>1]
        );

        $hammam = Subservice::updateOrCreate(
            ['slug'=>'hammam'],
            [
                'service_id' => $service->id,
                'service_slug' => $service->slug,
                'name_fr' => 'Hammam',
                'name_ar' => 'حمّام',
                'short_description_fr' => 'Rituel purifiant traditionnel avec savon noir et gommage.',
                'full_description_fr'  => 'Préparez la peau grâce au bain de vapeur...',
                'duration_minutes' => 60,
                'total_likes' => 42,
                'video_url' => 'https://www.youtube.com/embed/XXXXXXXX', // remplace
                'is_active' => true,
            ]
        );

        SubserviceMedia::updateOrCreate(
            ['subservice_id'=>$hammam->id,'sort'=>1],
            ['url'=>'https://picsum.photos/seed/hammam/900/600','title_fr'=>'Bain de vapeur']
        );

        SubservicePrice::updateOrCreate(
            ['subservice_id'=>$hammam->id,'sort'=>1],
            ['label_fr'=>'Rituel Classique','amount_cents'=>20000,'currency'=>'MAD']
        );
        SubservicePrice::updateOrCreate(
            ['subservice_id'=>$hammam->id,'sort'=>2],
            ['label_fr'=>'Gommage + Savon noir','amount_cents'=>30000,'currency'=>'MAD']
        );

        SubserviceEduVideo::updateOrCreate(
            ['subservice_id'=>$hammam->id,'topic'=>'benefits','sort'=>1],
            [
                'title_fr'=>'Bienfaits du Hammam',
                'description_fr'=>'Circulation, détente, peau plus douce.',
                'video_url'=>'https://www.youtube.com/embed/YYYYYYYY'
            ]
        );
    }
}
