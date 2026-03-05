<?php

namespace Database\Seeders;

use App\Models\Subholding;
use Illuminate\Database\Seeder;

class SubholdingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subholdings = [
            [
                'slug' => 'luminous-skin-labs',
                'name' => ['id' => 'Luminous Skin Labs', 'en' => 'Luminous Skin Labs'],
                'tagline' => ['id' => 'Riset skincare berbasis dermatologi modern', 'en' => 'Dermatology-led skincare research'],
                'profile' => [
                    'id' => 'Luminous Skin Labs mengembangkan formula skincare untuk kulit sensitif dengan pendekatan science-backed dan pengujian ketat.',
                    'en' => 'Luminous Skin Labs develops skincare formulas for sensitive skin through science-backed methods and strict testing.',
                ],
                'banner_path' => 'defaults/subholdings/luminous-banner.jpg',
                'promo_title' => ['id' => 'Skin Barrier Campaign', 'en' => 'Skin Barrier Campaign'],
                'promo_description' => ['id' => 'Paket hydration routine dengan diskon peluncuran 20%.', 'en' => 'Hydration routine bundle with 20% launch discount.'],
                'shopee_url' => 'https://shopee.co.id/luminousskinlabs',
                'tiktok_url' => 'https://www.tiktok.com',
                'instagram_url' => 'https://www.instagram.com/luminousskinlabs',
                'whatsapp_url' => 'https://wa.me/6282111111101',
                'support_email' => 'support@luminousskinlabs.test',
                'support_phone' => '+62 21 5000 1001',
                'office_address' => 'Jl. Inovasi Skincare No. 8, Bekasi',
                'meta_title' => ['id' => 'Luminous Skin Labs - Subholding Skincare', 'en' => 'Luminous Skin Labs - Skincare Subholding'],
                'meta_description' => ['id' => 'Profil subholding Luminous Skin Labs dengan fokus inovasi skincare.', 'en' => 'Subholding profile of Luminous Skin Labs focused on skincare innovation.'],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'velvet-color-cosmetics',
                'name' => ['id' => 'Velvet Color Cosmetics', 'en' => 'Velvet Color Cosmetics'],
                'tagline' => ['id' => 'Portofolio color cosmetics untuk market urban', 'en' => 'Color cosmetics portfolio for urban market'],
                'profile' => [
                    'id' => 'Velvet Color Cosmetics fokus pada produk makeup high performance dengan pigment intens, longwear, dan shade yang inklusif.',
                    'en' => 'Velvet Color Cosmetics focuses on high-performance makeup with rich pigment, longwear formulas, and inclusive shades.',
                ],
                'banner_path' => 'defaults/subholdings/velvet-banner.jpg',
                'promo_title' => ['id' => 'Color Forward Edition', 'en' => 'Color Forward Edition'],
                'promo_description' => ['id' => 'Peluncuran koleksi lip cream dan cushion terbaru.', 'en' => 'Launching our latest lip cream and cushion collection.'],
                'shopee_url' => 'https://shopee.co.id/velvetcolorcosmetics',
                'tiktok_url' => 'https://www.tiktok.com',
                'instagram_url' => 'https://www.instagram.com/velvetcolorcosmetics',
                'whatsapp_url' => 'https://wa.me/6282111111102',
                'support_email' => 'support@velvetcolorcosmetics.test',
                'support_phone' => '+62 21 5000 1002',
                'office_address' => 'Jl. Color Avenue No. 12, Jakarta Selatan',
                'meta_title' => ['id' => 'Velvet Color Cosmetics - Subholding Makeup', 'en' => 'Velvet Color Cosmetics - Makeup Subholding'],
                'meta_description' => ['id' => 'Profil subholding Velvet Color Cosmetics untuk kategori makeup.', 'en' => 'Subholding profile of Velvet Color Cosmetics for makeup category.'],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'botanique-personal-care',
                'name' => ['id' => 'Botanique Personal Care', 'en' => 'Botanique Personal Care'],
                'tagline' => ['id' => 'Perawatan tubuh dan rambut berbahan aktif botanikal', 'en' => 'Body and hair care powered by botanical actives'],
                'profile' => [
                    'id' => 'Botanique Personal Care menghadirkan rangkaian body and hair care dengan fokus formula lembut, efektif, dan ramah lingkungan.',
                    'en' => 'Botanique Personal Care delivers body and hair care lines focused on gentle, effective, and eco-conscious formulas.',
                ],
                'banner_path' => 'defaults/subholdings/botanique-banner.jpg',
                'promo_title' => ['id' => 'Nature Reset Routine', 'en' => 'Nature Reset Routine'],
                'promo_description' => ['id' => 'Koleksi body wash dan hair elixir untuk perawatan harian.', 'en' => 'Body wash and hair elixir collection for daily care.'],
                'shopee_url' => 'https://shopee.co.id/botaniquepersonalcare',
                'tiktok_url' => 'https://www.tiktok.com',
                'instagram_url' => 'https://www.instagram.com/botaniquepersonalcare',
                'whatsapp_url' => 'https://wa.me/6282111111103',
                'support_email' => 'support@botaniquepersonalcare.test',
                'support_phone' => '+62 21 5000 1003',
                'office_address' => 'Jl. Botanical Park No. 3, Tangerang',
                'meta_title' => ['id' => 'Botanique Personal Care - Subholding Personal Care', 'en' => 'Botanique Personal Care - Personal Care Subholding'],
                'meta_description' => ['id' => 'Profil subholding Botanique Personal Care dengan produk body dan hair care.', 'en' => 'Subholding profile of Botanique Personal Care with body and hair care products.'],
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($subholdings as $payload) {
            $subholding = Subholding::query()->updateOrCreate(['slug' => $payload['slug']], $payload);

            foreach ($this->productCatalog($payload['slug']) as $product) {
                $subholding->products()->updateOrCreate(
                    ['slug' => $product['slug']],
                    $product
                );
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function productCatalog(string $subholdingSlug): array
    {
        return match ($subholdingSlug) {
            'luminous-skin-labs' => [
                [
                    'slug' => 'radiance-barrier-serum',
                    'category' => 'Skincare',
                    'name' => ['id' => 'Radiance Barrier Serum', 'en' => 'Radiance Barrier Serum'],
                    'summary' => ['id' => 'Serum penguat skin barrier dengan niacinamide dan ceramide.', 'en' => 'Skin barrier serum with niacinamide and ceramide.'],
                    'description' => ['id' => 'Diformulasikan untuk menenangkan iritasi ringan sekaligus menjaga hidrasi kulit sepanjang hari.', 'en' => 'Formulated to calm mild irritation while keeping skin hydrated all day.'],
                    'price_label' => 'Rp 189.000',
                    'warranty_info' => 'Garansi kepuasan 14 hari',
                    'feature_highlights' => [
                        'Niacinamide + Ceramide Complex',
                        'Dermatologically Tested',
                        'Alcohol Free & Fragrance Free',
                    ],
                    'technical_specs' => [
                        'Netto 30 ml',
                        'Tekstur watery serum',
                        'Klaim: memperkuat skin barrier',
                    ],
                    'gallery_images' => [
                        'defaults/products/radiance-barrier-serum.jpg',
                        'defaults/products/hydra-calm-moisturizer.jpg',
                    ],
                    'image_path' => 'defaults/products/radiance-barrier-serum.jpg',
                    'cta_url' => 'https://shopee.co.id/luminousskinlabs',
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'slug' => 'hydra-calm-moisturizer',
                    'category' => 'Skincare',
                    'name' => ['id' => 'Hydra Calm Moisturizer', 'en' => 'Hydra Calm Moisturizer'],
                    'summary' => ['id' => 'Moisturizer ringan untuk kulit kering dan sensitif.', 'en' => 'Lightweight moisturizer for dry and sensitive skin.'],
                    'description' => ['id' => 'Tekstur cepat menyerap dengan kandungan panthenol untuk membantu menenangkan kulit reaktif.', 'en' => 'Fast-absorbing texture with panthenol to help calm reactive skin.'],
                    'price_label' => 'Rp 159.000',
                    'warranty_info' => 'Garansi kepuasan 14 hari',
                    'feature_highlights' => [
                        'Panthenol & Beta-Glucan',
                        'Barrier Lock Hydration',
                        'Non-comedogenic',
                    ],
                    'technical_specs' => [
                        'Netto 50 ml',
                        'Krim gel ringan',
                        'Untuk kulit sensitif',
                    ],
                    'gallery_images' => [
                        'defaults/products/hydra-calm-moisturizer.jpg',
                        'defaults/products/radiance-barrier-serum.jpg',
                    ],
                    'image_path' => 'defaults/products/hydra-calm-moisturizer.jpg',
                    'cta_url' => 'https://shopee.co.id/luminousskinlabs',
                    'is_featured' => false,
                    'is_active' => true,
                    'sort_order' => 2,
                ],
            ],
            'velvet-color-cosmetics' => [
                [
                    'slug' => 'velvet-matte-lip-cream',
                    'category' => 'Color Cosmetics',
                    'name' => ['id' => 'Velvet Matte Lip Cream', 'en' => 'Velvet Matte Lip Cream'],
                    'summary' => ['id' => 'Lip cream transfer-resistant dengan pigment tinggi.', 'en' => 'Transfer-resistant lip cream with high pigment.'],
                    'description' => ['id' => 'Menghasilkan warna intens dan nyaman dipakai hingga 12 jam tanpa terasa berat.', 'en' => 'Delivers intense color and comfortable wear for up to 12 hours without feeling heavy.'],
                    'price_label' => 'Rp 89.000',
                    'warranty_info' => 'Garansi produk resmi distributor',
                    'feature_highlights' => [
                        'High Pigment Formula',
                        'Transfer Resistant',
                        '12H Longwear Finish',
                    ],
                    'technical_specs' => [
                        'Netto 4.2 g',
                        'Aplikator presisi',
                        'Shade: 12 pilihan warna',
                    ],
                    'gallery_images' => [
                        'defaults/products/velvet-matte-lip-cream.jpg',
                        'defaults/products/glass-glow-cushion.jpg',
                    ],
                    'image_path' => 'defaults/products/velvet-matte-lip-cream.jpg',
                    'cta_url' => 'https://shopee.co.id/velvetcolorcosmetics',
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'slug' => 'glass-glow-cushion',
                    'category' => 'Color Cosmetics',
                    'name' => ['id' => 'Glass Glow Cushion', 'en' => 'Glass Glow Cushion'],
                    'summary' => ['id' => 'Cushion breathable finish dewy dengan SPF.', 'en' => 'Breathable dewy-finish cushion with SPF.'],
                    'description' => ['id' => 'Coverage buildable dengan hasil kulit sehat bercahaya untuk aktivitas harian.', 'en' => 'Buildable coverage with healthy radiant skin finish for daily activities.'],
                    'price_label' => 'Rp 139.000',
                    'warranty_info' => 'Garansi produk resmi distributor',
                    'feature_highlights' => [
                        'SPF 35 PA+++',
                        'Buildable Medium Coverage',
                        'Dewy Skin Finish',
                    ],
                    'technical_specs' => [
                        'Netto 15 g',
                        'Puff anti-bacterial',
                        'Cocok untuk daily makeup',
                    ],
                    'gallery_images' => [
                        'defaults/products/glass-glow-cushion.jpg',
                        'defaults/products/velvet-matte-lip-cream.jpg',
                    ],
                    'image_path' => 'defaults/products/glass-glow-cushion.jpg',
                    'cta_url' => 'https://shopee.co.id/velvetcolorcosmetics',
                    'is_featured' => false,
                    'is_active' => true,
                    'sort_order' => 2,
                ],
            ],
            'botanique-personal-care' => [
                [
                    'slug' => 'botanical-body-wash',
                    'category' => 'Personal Care',
                    'name' => ['id' => 'Botanical Body Wash', 'en' => 'Botanical Body Wash'],
                    'summary' => ['id' => 'Body wash pH-balanced dengan aroma menenangkan.', 'en' => 'pH-balanced body wash with calming scent.'],
                    'description' => ['id' => 'Membersihkan tanpa membuat kulit terasa kering dengan kandungan botanical cleanser.', 'en' => 'Cleanses without stripping moisture using botanical cleansers.'],
                    'price_label' => 'Rp 69.000',
                    'warranty_info' => 'Garansi produk resmi distributor',
                    'feature_highlights' => [
                        'pH Balanced Formula',
                        'Sulfate Minimal Cleanser',
                        'Aroma Lavender Botanikal',
                    ],
                    'technical_specs' => [
                        'Netto 300 ml',
                        'Botol recyclable',
                        'Cocok untuk kulit normal-sensitif',
                    ],
                    'gallery_images' => [
                        'defaults/products/botanical-body-wash.jpg',
                        'defaults/products/hair-repair-elixir.jpg',
                    ],
                    'image_path' => 'defaults/products/botanical-body-wash.jpg',
                    'cta_url' => 'https://shopee.co.id/botaniquepersonalcare',
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'slug' => 'hair-repair-elixir',
                    'category' => 'Personal Care',
                    'name' => ['id' => 'Hair Repair Elixir', 'en' => 'Hair Repair Elixir'],
                    'summary' => ['id' => 'Serum rambut untuk mengurangi kusut dan patah.', 'en' => 'Hair serum to reduce frizz and breakage.'],
                    'description' => ['id' => 'Diperkaya botanical oil untuk membantu menutrisi batang rambut dan menjaga kilau alami.', 'en' => 'Enriched with botanical oils to nourish hair strands and maintain natural shine.'],
                    'price_label' => 'Rp 99.000',
                    'warranty_info' => 'Garansi produk resmi distributor',
                    'feature_highlights' => [
                        'Anti-Frizz Technology',
                        'Botanical Oil Complex',
                        'Heat Protection Layer',
                    ],
                    'technical_specs' => [
                        'Netto 50 ml',
                        'Serum leave-on',
                        'Untuk rambut rusak dan kering',
                    ],
                    'gallery_images' => [
                        'defaults/products/hair-repair-elixir.jpg',
                        'defaults/products/botanical-body-wash.jpg',
                    ],
                    'image_path' => 'defaults/products/hair-repair-elixir.jpg',
                    'cta_url' => 'https://shopee.co.id/botaniquepersonalcare',
                    'is_featured' => false,
                    'is_active' => true,
                    'sort_order' => 2,
                ],
            ],
            default => [],
        };
    }
}
