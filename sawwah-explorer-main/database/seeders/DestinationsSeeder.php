<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Destination;

class DestinationsSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |------------------------------------------------------------------
        | كلّ البيانات في مصفوفة واحدة
        |------------------------------------------------------------------
        |   - slug يحسمه الكود إن لم تُمرِّره
        |   - يمكن إضافة وجهات جديدة بلمسة واحدة
        */
        $data = [
            [
                // ─── AlUla ────────────────────────────────────────────────
                'slug'   => 'alula',
                'names'  => ['ar' => 'العُلا', 'en' => 'AlUla'],
                'intro'  => ['ar' => 'مدينة غنية بالتراث والتاريخ…',
                             'en' => 'Heritage-rich city…'],
                'hero'   => 'destinations/alula/hero.jpg',
                'lat'    => 26.6073,
                'lng'    => 37.9239,

                'hotels' => [
                    [
                        'names'      => ['ar' => 'أور هابيتاس العُلا',
                                         'en' => 'Our Habitas AlUla'],
                        'category'   => 5,
                        'price'      => 135_000,  // هللات
                        'currency'   => 'SAR',
                        'descriptions' => [
                            'ar' => 'مسبح لا متناهي وإطلالات…',
                            'en' => 'Infinity pool and views…',
                        ],
                    ],
                    // أضف فنادق أخرى هنا…
                ],

                'trips'  => [
                    [
                        'title'       => 'Hegra Tour',
                        'description' => 'Guided heritage tour in Hegra.',
                        'price'       => 9_500,
                        'location'    => 'Hegra, AlUla',
                        'type'        => 'tour',
                        'category'    => 'heritage',
                        'image'       => 'destinations/alula/hegra.jpg',
                    ],
                    // أضف رحلات أخرى هنا…
                ],
            ],

            [
                // ─── Abha ────────────────────────────────────────────────
                'slug'   => 'abha',
                'names'  => ['ar' => 'أبها', 'en' => 'Abha'],
                'intro'  => ['ar' => 'عروس الجنوب بطقس معتدل…',
                             'en' => 'Mountain city with mild climate…'],
                'hero'   => 'destinations/abha/hero.jpg',
                'lat'    => 18.2164,
                'lng'    => 42.5053,

                'hotels' => [
                    [
                        'names'      => ['ar' => 'بلو إن بوتيك',
                                         'en' => 'Blue Inn Boutique'],
                        'category'   => 4,
                        'price'      => 69_000,
                        'currency'   => 'SAR',
                    ],
                ],

                'trips'  => [
                    [
                        'title'       => 'Habala Cable Car',
                        'description' => 'Cable-car trip to historic Habala village.',
                        'price'       => 2_000,
                        'location'    => 'Habala, Abha',
                        'type'        => 'tour',
                        'category'    => 'adventure',
                    ],
                ],
            ],
            // أضف جدة / الرياض بسهولة هنا…
        ];

        /*--------------------------------------------------------------
        |   استيراد البيانات
        --------------------------------------------------------------*/
        foreach ($data as $dest) {
            // ① الوجهة
            $destination = Destination::updateOrCreate(
                ['slug' => $dest['slug'] ?? Str::slug($dest['names']['en'])],
                [
                    'name_ar'    => $dest['names']['ar'],
                    'name_en'    => $dest['names']['en'],
                    'intro_ar'   => $dest['intro']['ar'],
                    'intro_en'   => $dest['intro']['en'],
                    'hero_image' => $dest['hero'],
                    'lat'        => $dest['lat'],
                    'lng'        => $dest['lng'],
                ]
            );

            // ② الفنادق
            foreach ($dest['hotels'] ?? [] as $hotel) {
                $destination->hotels()->updateOrCreate(
                    ['name_en' => $hotel['names']['en']],
                    [
                        'name_ar'         => $hotel['names']['ar'],
                        'category'        => $hotel['category'],
                        'price_per_night' => $hotel['price'],
                        'currency'        => $hotel['currency'],
                        'description_ar'  => $hotel['descriptions']['ar'] ?? null,
                        'description_en'  => $hotel['descriptions']['en'] ?? null,
                    ]
                );
            }

            // ③ الرحلات / الفعاليات
            foreach ($dest['trips'] ?? [] as $trip) {
                $destination->trips()->updateOrCreate(
                    ['title' => $trip['title']],
                    [
                        'description' => $trip['description'],
                        'price'       => $trip['price'],
                        'location'    => $trip['location'] ?? null,
                        'type'        => $trip['type'] ?? 'trip',
                        'category'    => $trip['category'] ?? null,
                        'image'       => $trip['image'] ?? null,
                    ]
                );
            }
        }
    }
}
