<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Subholding;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subholdingIds = Subholding::query()->pluck('id', 'slug');

        $faqs = [
            [
                'subholding_slug' => 'luminous-skin-labs',
                'category' => 'warranty',
                'question' => [
                    'id' => 'Bagaimana cara klaim garansi produk?',
                    'en' => 'How do I claim product warranty?',
                ],
                'answer' => [
                    'id' => 'Daftarkan produk terlebih dahulu melalui form registrasi produk, lalu hubungi service center resmi terdekat dengan membawa bukti pembelian.',
                    'en' => 'Register your product first through product registration form, then contact the nearest official service center and bring proof of purchase.',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'subholding_slug' => 'luminous-skin-labs',
                'category' => 'registration',
                'question' => [
                    'id' => 'Apa data yang dibutuhkan untuk registrasi produk?',
                    'en' => 'What data is required for product registration?',
                ],
                'answer' => [
                    'id' => 'Nomor seri, tanggal pembelian, nama pembeli, email, dan nomor telepon aktif.',
                    'en' => 'Serial number, purchase date, buyer name, email, and active phone number.',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'subholding_slug' => 'velvet-color-cosmetics',
                'category' => 'usage',
                'question' => [
                    'id' => 'Bagaimana memilih shade cushion yang tepat?',
                    'en' => 'How to choose the right cushion shade?',
                ],
                'answer' => [
                    'id' => 'Gunakan panduan shade chart resmi dan sesuaikan dengan undertone kulit Anda. Jika ragu, hubungi beauty advisor kami.',
                    'en' => 'Use our official shade chart and match it with your skin undertone. If unsure, contact our beauty advisor.',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'subholding_slug' => 'botanique-personal-care',
                'category' => 'ev',
                'question' => [
                    'id' => 'Apakah tersedia test ride untuk showroom EV?',
                    'en' => 'Is test ride available for EV showroom?',
                ],
                'answer' => [
                    'id' => 'Ya, beberapa showroom EV menyediakan test ride sesuai jadwal operasional. Silakan cek lokasi pada section showroom EV.',
                    'en' => 'Yes, selected EV showrooms provide test rides based on operating schedule. Please check available locations in EV showroom section.',
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'subholding_slug' => null,
                'category' => 'support',
                'question' => [
                    'id' => 'Bagaimana menghubungi customer support?',
                    'en' => 'How can I contact customer support?',
                ],
                'answer' => [
                    'id' => 'Anda dapat menghubungi kami melalui email, telepon, WhatsApp, atau form contact pada halaman subholding.',
                    'en' => 'You can contact us via email, phone, WhatsApp, or contact form on subholding page.',
                ],
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $item) {
            $subholdingSlug = $item['subholding_slug'];
            unset($item['subholding_slug']);

            $item['subholding_id'] = $subholdingSlug ? ($subholdingIds[$subholdingSlug] ?? null) : null;

            Faq::query()->updateOrCreate(
                [
                    'subholding_id' => $item['subholding_id'],
                    'sort_order' => $item['sort_order'],
                ],
                $item
            );
        }
    }
}
