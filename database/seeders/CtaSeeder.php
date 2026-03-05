<?php

namespace Database\Seeders;

use App\Models\Cta;
use App\Models\Subholding;
use Illuminate\Database\Seeder;

class CtaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cta::query()->updateOrCreate(
            ['campaign_name' => 'Home Beauty Partnership CTA'],
            [
                'page_key' => 'home',
                'title' => ['id' => 'Kolaborasi untuk Inovasi Produk Kecantikan', 'en' => 'Collaborate for Beauty Product Innovation'],
                'button_text' => ['id' => 'Diskusi Kemitraan', 'en' => 'Discuss Partnership'],
                'destination_url' => 'https://wa.me/6282111111199',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        foreach (Subholding::query()->get() as $subholding) {
            Cta::query()->updateOrCreate(
                ['campaign_name' => 'CTA '.$subholding->slug],
                [
                    'subholding_id' => $subholding->id,
                    'page_key' => 'subholding',
                    'title' => ['id' => 'Terhubung dengan tim '.$subholding->name['id'], 'en' => 'Connect with '.$subholding->name['en'].' team'],
                    'button_text' => ['id' => 'Konsultasi Produk', 'en' => 'Product Consultation'],
                    'destination_url' => $subholding->whatsapp_url ?? 'https://wa.me/6282111111199',
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );
        }
    }
}
