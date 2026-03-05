<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Subholding;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner::query()->updateOrCreate(
            ['placement' => 'holding-hero', 'sort_order' => 1],
            [
                'title' => ['id' => 'Membentuk Masa Depan Industri Kecantikan', 'en' => 'Shaping the Future of Beauty Industry'],
                'subtitle' => ['id' => 'Aurora Beauty Group menghadirkan inovasi skincare, makeup, dan personal care berbasis riset.', 'en' => 'Aurora Beauty Group delivers research-driven innovation across skincare, makeup, and personal care.'],
                'image_path' => 'defaults/holding-hero.jpg',
                'video_url' => '/storage/defaults/holding-hero.mp4',
                'link_url' => '/id/careers',
                'is_active' => true,
            ]
        );

        $subholdings = Subholding::query()->get();

        foreach ($subholdings as $subholding) {
            $bannerImage = match ($subholding->slug) {
                'luminous-skin-labs' => 'defaults/subholdings/luminous-banner.jpg',
                'velvet-color-cosmetics' => 'defaults/subholdings/velvet-banner.jpg',
                'botanique-personal-care' => 'defaults/subholdings/botanique-banner.jpg',
                default => 'defaults/holding-hero.jpg',
            };

            Banner::query()->updateOrCreate(
                [
                    'subholding_id' => $subholding->id,
                    'placement' => 'subholding',
                ],
                [
                    'title' => [
                        'id' => 'Highlight '.$subholding->name['id'],
                        'en' => $subholding->name['en'].' Highlight',
                    ],
                    'subtitle' => ['id' => 'Koleksi produk dan program terbaru untuk market kecantikan.', 'en' => 'Latest product collections and programs for beauty market.'],
                    'image_path' => $bannerImage,
                    'link_url' => null,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );
        }
    }
}
