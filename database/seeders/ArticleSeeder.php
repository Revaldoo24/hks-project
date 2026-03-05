<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Subholding;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subholdingIds = Subholding::query()->pluck('id', 'slug');

        $articles = [
            [
                'slug' => 'tren-skincare-sensitive-skin-2026',
                'subholding_slug' => 'luminous-skin-labs',
                'title' => ['id' => 'Tren Skincare Kulit Sensitif 2026', 'en' => 'Sensitive Skin Skincare Trends 2026'],
                'excerpt' => ['id' => 'Insight tim R&D kami tentang kebutuhan skin barrier di pasar Asia Tenggara.', 'en' => 'Insights from our R&D team on skin barrier needs in Southeast Asia.'],
                'content' => ['id' => 'Tim Luminous Skin Labs melihat peningkatan demand untuk formula minim iritan, fragrance-free, dan multi-benefit. Fokus kami adalah performa klinis yang tetap nyaman untuk pemakaian harian.', 'en' => 'Our Luminous Skin Labs team sees growing demand for low-irritant, fragrance-free, and multi-benefit formulas. We focus on clinically performing products that remain comfortable for daily use.'],
                'thumbnail_path' => 'defaults/articles/clean-beauty-lab.jpg',
                'status' => 'published',
                'published_at' => now()->subDays(8),
                'meta_title' => ['id' => 'Tren Skincare Kulit Sensitif 2026', 'en' => 'Sensitive Skin Skincare Trends 2026'],
                'meta_description' => ['id' => 'Prediksi tren skincare berbasis data riset internal.', 'en' => 'Trend forecast based on internal research data.'],
            ],
            [
                'slug' => 'riset-formula-halal-berkelanjutan',
                'subholding_slug' => 'luminous-skin-labs',
                'title' => ['id' => 'Riset Formula Halal dan Berkelanjutan', 'en' => 'Research on Halal and Sustainable Formulation'],
                'excerpt' => ['id' => 'Langkah pengembangan formula yang aman, efektif, dan bertanggung jawab.', 'en' => 'Our development approach for safe, effective, and responsible formulas.'],
                'content' => ['id' => 'Kami memperkuat proses seleksi bahan baku, traceability supplier, dan uji stabilitas agar setiap produk memenuhi standar kualitas, regulasi, dan prinsip keberlanjutan.', 'en' => 'We strengthen raw material selection, supplier traceability, and stability testing to ensure each product meets quality standards, regulations, and sustainability principles.'],
                'thumbnail_path' => 'defaults/articles/halal-formulation.jpg',
                'status' => 'published',
                'published_at' => now()->subDays(6),
                'meta_title' => ['id' => 'Riset Formula Halal Berkelanjutan', 'en' => 'Halal Sustainable Formula Research'],
                'meta_description' => ['id' => 'Pendekatan riset bahan baku dan quality assurance produk beauty.', 'en' => 'Approach to ingredient research and quality assurance for beauty products.'],
            ],
            [
                'slug' => 'behind-the-lab-rd-center-bekasi',
                'subholding_slug' => 'luminous-skin-labs',
                'title' => ['id' => 'Behind The Lab: R&D Center Bekasi', 'en' => 'Behind The Lab: Bekasi R&D Center'],
                'excerpt' => ['id' => 'Melihat proses riset dari ide produk hingga prototipe final.', 'en' => 'A look at how product ideas become final prototypes.'],
                'content' => ['id' => 'R&D Center kami menggabungkan consumer insight, formulation science, dan rapid prototyping untuk mempercepat time-to-market tanpa mengorbankan keamanan produk.', 'en' => 'Our R&D Center combines consumer insight, formulation science, and rapid prototyping to shorten time-to-market without compromising product safety.'],
                'thumbnail_path' => 'defaults/articles/innovation-center.jpg',
                'status' => 'published',
                'published_at' => now()->subDays(4),
                'meta_title' => ['id' => 'Behind The Lab R&D Center Bekasi', 'en' => 'Behind The Lab Bekasi R&D Center'],
                'meta_description' => ['id' => 'Proses inovasi produk kecantikan dari tim riset internal.', 'en' => 'Beauty product innovation process from our internal research team.'],
            ],
            [
                'slug' => 'ekspansi-brand-ke-asia-tenggara',
                'subholding_slug' => 'velvet-color-cosmetics',
                'title' => ['id' => 'Ekspansi Brand ke Asia Tenggara', 'en' => 'Brand Expansion Across Southeast Asia'],
                'excerpt' => ['id' => 'Strategi go-to-market lintas negara untuk kategori skincare dan makeup.', 'en' => 'Cross-country go-to-market strategy for skincare and makeup categories.'],
                'content' => ['id' => 'Melalui pendekatan channel-first dan adaptasi lokal, kami memperluas distribusi melalui marketplace dan mitra retail strategis di beberapa kota utama.', 'en' => 'Through a channel-first and localized approach, we expand distribution via marketplaces and strategic retail partners in key cities.'],
                'thumbnail_path' => 'defaults/articles/sea-expansion.jpg',
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'meta_title' => ['id' => 'Ekspansi Brand Asia Tenggara', 'en' => 'Southeast Asia Brand Expansion'],
                'meta_description' => ['id' => 'Update strategi ekspansi regional Aurora Beauty Group.', 'en' => 'Regional expansion strategy update from Aurora Beauty Group.'],
            ],
            [
                'slug' => 'teknologi-packaging-ramah-lingkungan',
                'subholding_slug' => 'botanique-personal-care',
                'title' => ['id' => 'Teknologi Packaging Ramah Lingkungan', 'en' => 'Eco-Friendly Packaging Technology'],
                'excerpt' => ['id' => 'Inisiatif pengurangan material virgin plastic pada lini personal care.', 'en' => 'Initiatives to reduce virgin plastic use in personal care lines.'],
                'content' => ['id' => 'Kami mengadopsi desain kemasan refill-ready dan material daur ulang untuk menurunkan jejak karbon serta mendorong perilaku konsumsi yang lebih bertanggung jawab.', 'en' => 'We adopt refill-ready packaging and recycled materials to reduce carbon footprint and encourage more responsible consumption behavior.'],
                'thumbnail_path' => 'defaults/articles/sustainable-packaging.jpg',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'meta_title' => ['id' => 'Teknologi Packaging Ramah Lingkungan', 'en' => 'Eco-Friendly Packaging Technology'],
                'meta_description' => ['id' => 'Program sustainability untuk kemasan produk kecantikan.', 'en' => 'Sustainability program for beauty product packaging.'],
            ],
            [
                'slug' => 'program-inkubasi-beauty-creator',
                'subholding_slug' => 'velvet-color-cosmetics',
                'title' => ['id' => 'Program Inkubasi Beauty Creator', 'en' => 'Beauty Creator Incubation Program'],
                'excerpt' => ['id' => 'Program kolaborasi untuk mengembangkan edukasi produk berbasis komunitas.', 'en' => 'A collaboration program to develop community-driven product education.'],
                'content' => ['id' => 'Aurora Beauty Group membuka program inkubasi untuk creator terpilih agar dapat berkolaborasi dalam campaign edukatif, review transparan, dan peluncuran produk baru.', 'en' => 'Aurora Beauty Group launches an incubation program for selected creators to collaborate in educational campaigns, transparent reviews, and new product launches.'],
                'thumbnail_path' => 'defaults/articles/creator-incubator.jpg',
                'status' => 'published',
                'published_at' => now()->subDay(),
                'meta_title' => ['id' => 'Program Inkubasi Beauty Creator', 'en' => 'Beauty Creator Incubation Program'],
                'meta_description' => ['id' => 'Inisiatif employer branding dan community activation.', 'en' => 'Employer branding and community activation initiative.'],
            ],
        ];

        foreach ($articles as $article) {
            $subholdingSlug = $article['subholding_slug'];
            unset($article['subholding_slug']);

            $article['subholding_id'] = $subholdingIds[$subholdingSlug] ?? null;

            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
