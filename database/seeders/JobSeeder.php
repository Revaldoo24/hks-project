<?php

namespace Database\Seeders;

use App\Models\Applicant;
use App\Models\Job;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobs = [
            [
                'slug' => 'formulation-rd-scientist',
                'title' => ['id' => 'Formulation R&D Scientist', 'en' => 'Formulation R&D Scientist'],
                'location' => 'Bekasi',
                'employment_type' => 'Full-time',
                'description' => [
                    'id' => 'Mengembangkan formula skincare dan personal care berdasarkan consumer insight serta standar stabilitas laboratorium.',
                    'en' => 'Develop skincare and personal care formulas based on consumer insight and laboratory stability standards.',
                ],
                'requirements' => [
                    'id' => 'S1 Farmasi/Kimia, pengalaman R&D minimal 3 tahun, memahami BPOM dan GMP.',
                    'en' => 'Bachelor degree in Pharmacy/Chemistry, minimum 3 years in R&D, familiar with BPOM and GMP.',
                ],
                'status' => 'open',
                'published_at' => now()->subDays(5),
                'closes_at' => now()->addDays(25),
                'meta_title' => ['id' => 'Karir Formulation R&D Scientist', 'en' => 'Formulation R&D Scientist Career'],
                'meta_description' => ['id' => 'Lowongan Formulation R&D Scientist di Aurora Beauty Group.', 'en' => 'Formulation R&D Scientist vacancy at Aurora Beauty Group.'],
            ],
            [
                'slug' => 'brand-manager-color-cosmetics',
                'title' => ['id' => 'Brand Manager Color Cosmetics', 'en' => 'Brand Manager Color Cosmetics'],
                'location' => 'Jakarta',
                'employment_type' => 'Full-time',
                'description' => [
                    'id' => 'Memimpin strategi brand untuk kategori makeup termasuk campaign 360, launch plan, dan channel strategy.',
                    'en' => 'Lead brand strategy for makeup category including 360 campaigns, launch plan, and channel strategy.',
                ],
                'requirements' => [
                    'id' => 'Pengalaman brand/marketing minimal 4 tahun di FMCG atau beauty category.',
                    'en' => 'Minimum 4 years of brand/marketing experience in FMCG or beauty category.',
                ],
                'status' => 'open',
                'published_at' => now()->subDays(4),
                'closes_at' => now()->addDays(20),
                'meta_title' => ['id' => 'Karir Brand Manager Color Cosmetics', 'en' => 'Brand Manager Color Cosmetics Career'],
                'meta_description' => ['id' => 'Lowongan Brand Manager untuk lini makeup.', 'en' => 'Brand Manager vacancy for makeup line.'],
            ],
            [
                'slug' => 'regulatory-affairs-officer',
                'title' => ['id' => 'Regulatory Affairs Officer', 'en' => 'Regulatory Affairs Officer'],
                'location' => 'Jakarta',
                'employment_type' => 'Full-time',
                'description' => [
                    'id' => 'Mengelola registrasi produk, compliance label, dan dokumentasi regulasi untuk pasar domestik dan regional.',
                    'en' => 'Manage product registration, label compliance, and regulatory documentation for domestic and regional markets.',
                ],
                'requirements' => [
                    'id' => 'Memahami proses registrasi BPOM dan dokumen CPKB.',
                    'en' => 'Understand BPOM registration process and CPKB documentation.',
                ],
                'status' => 'open',
                'published_at' => now()->subDays(3),
                'closes_at' => now()->addDays(18),
                'meta_title' => ['id' => 'Karir Regulatory Affairs Officer', 'en' => 'Regulatory Affairs Officer Career'],
                'meta_description' => ['id' => 'Posisi Regulatory Affairs untuk perusahaan beauty.', 'en' => 'Regulatory Affairs position for a beauty company.'],
            ],
            [
                'slug' => 'ecommerce-marketplace-specialist',
                'title' => ['id' => 'E-Commerce Marketplace Specialist', 'en' => 'E-Commerce Marketplace Specialist'],
                'location' => 'Jakarta',
                'employment_type' => 'Full-time',
                'description' => [
                    'id' => 'Mengoptimasi performa toko official di Shopee dan TikTok Shop, termasuk campaign, live commerce, dan conversion funnel.',
                    'en' => 'Optimize official stores on Shopee and TikTok Shop, including campaigns, live commerce, and conversion funnel.',
                ],
                'requirements' => [
                    'id' => 'Pengalaman marketplace operation minimal 2 tahun dan familiar dengan dashboard ads.',
                    'en' => 'Minimum 2 years in marketplace operations and familiar with ads dashboard.',
                ],
                'status' => 'open',
                'published_at' => now()->subDays(2),
                'closes_at' => now()->addDays(15),
                'meta_title' => ['id' => 'Karir E-Commerce Marketplace Specialist', 'en' => 'E-Commerce Marketplace Specialist Career'],
                'meta_description' => ['id' => 'Lowongan tim digital commerce Aurora Beauty Group.', 'en' => 'Digital commerce team vacancy at Aurora Beauty Group.'],
            ],
            [
                'slug' => 'supply-chain-planner',
                'title' => ['id' => 'Supply Chain Planner', 'en' => 'Supply Chain Planner'],
                'location' => 'Cikarang',
                'employment_type' => 'Full-time',
                'description' => [
                    'id' => 'Merencanakan kebutuhan produksi, material, dan distribusi agar service level tetap optimal.',
                    'en' => 'Plan production, material, and distribution requirements to maintain optimal service level.',
                ],
                'requirements' => [
                    'id' => 'Pengalaman demand planning atau supply planning minimal 3 tahun.',
                    'en' => 'Minimum 3 years of demand planning or supply planning experience.',
                ],
                'status' => 'closed',
                'published_at' => now()->subDays(14),
                'closes_at' => now()->subDays(1),
                'meta_title' => ['id' => 'Karir Supply Chain Planner', 'en' => 'Supply Chain Planner Career'],
                'meta_description' => ['id' => 'Posisi supply chain untuk mendukung skala bisnis beauty.', 'en' => 'Supply chain role to support beauty business scale.'],
            ],
        ];

        foreach ($jobs as $payload) {
            Job::query()->updateOrCreate(['slug' => $payload['slug']], $payload);
        }

        $rdJob = Job::query()->where('slug', 'formulation-rd-scientist')->first();
        $brandJob = Job::query()->where('slug', 'brand-manager-color-cosmetics')->first();

        if ($rdJob) {
            Applicant::query()->updateOrCreate(
                ['email' => 'amelia.pratama@example.test'],
                [
                    'job_id' => $rdJob->id,
                    'full_name' => 'Amelia Pratama',
                    'phone' => '+62 812 8888 1001',
                    'domicile' => 'Bekasi',
                    'cover_letter' => 'Saya memiliki pengalaman 4 tahun dalam formulation skincare dan ingin berkontribusi pada pengembangan produk berbasis riset klinis.',
                    'cv_path' => 'applicants/cv/demo-cv.pdf',
                    'locale' => 'id',
                    'applied_at' => now()->subDays(2),
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Seeder/Demo',
                ]
            );
        }

        if ($brandJob) {
            Applicant::query()->updateOrCreate(
                ['email' => 'nathan.wijaya@example.test'],
                [
                    'job_id' => $brandJob->id,
                    'full_name' => 'Nathan Wijaya',
                    'phone' => '+62 812 8888 1002',
                    'domicile' => 'Jakarta',
                    'cover_letter' => 'Saya berpengalaman memimpin campaign launch beauty product dan ingin memperkuat pertumbuhan brand di market regional.',
                    'cv_path' => 'applicants/cv/demo-cv.pdf',
                    'locale' => 'en',
                    'applied_at' => now()->subDay(),
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Seeder/Demo',
                ]
            );
        }
    }
}
