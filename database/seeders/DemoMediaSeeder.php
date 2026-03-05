<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoMediaSeeder extends Seeder
{
    /**
     * @var array<string, string>
     */
    private const PUBLIC_ASSETS = [
        'defaults/holding-hero.jpg' => 'https://images.pexels.com/photos/3762663/pexels-photo-3762663.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'defaults/holding-hero.mp4' => 'https://samplelib.com/lib/preview/mp4/sample-5s.mp4',

        'defaults/subholdings/luminous-banner.jpg' => 'https://images.pexels.com/photos/2693644/pexels-photo-2693644.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'defaults/subholdings/velvet-banner.jpg' => 'https://images.pexels.com/photos/2693645/pexels-photo-2693645.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'defaults/subholdings/botanique-banner.jpg' => 'https://images.pexels.com/photos/2533266/pexels-photo-2533266.jpeg?auto=compress&cs=tinysrgb&w=1600',

        'defaults/products/radiance-barrier-serum.jpg' => 'https://images.pexels.com/photos/7755656/pexels-photo-7755656.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/products/hydra-calm-moisturizer.jpg' => 'https://images.pexels.com/photos/6475044/pexels-photo-6475044.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/products/velvet-matte-lip-cream.jpg' => 'https://images.pexels.com/photos/2113855/pexels-photo-2113855.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/products/glass-glow-cushion.jpg' => 'https://images.pexels.com/photos/7796520/pexels-photo-7796520.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/products/botanical-body-wash.jpg' => 'https://images.pexels.com/photos/3993449/pexels-photo-3993449.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/products/hair-repair-elixir.jpg' => 'https://images.pexels.com/photos/3148938/pexels-photo-3148938.jpeg?auto=compress&cs=tinysrgb&w=1200',

        'defaults/articles/clean-beauty-lab.jpg' => 'https://images.pexels.com/photos/3762800/pexels-photo-3762800.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/articles/halal-formulation.jpg' => 'https://images.pexels.com/photos/3373736/pexels-photo-3373736.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/articles/innovation-center.jpg' => 'https://images.pexels.com/photos/2536965/pexels-photo-2536965.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/articles/sea-expansion.jpg' => 'https://images.pexels.com/photos/3850656/pexels-photo-3850656.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/articles/sustainable-packaging.jpg' => 'https://images.pexels.com/photos/2690323/pexels-photo-2690323.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'defaults/articles/creator-incubator.jpg' => 'https://images.pexels.com/photos/3762663/pexels-photo-3762663.jpeg?auto=compress&cs=tinysrgb&w=1200',
    ];

    /**
     * @var array<string, string>
     */
    private const PRIVATE_ASSETS = [
        'applicants/cv/demo-cv.pdf' => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
    ];

    public function run(): void
    {
        foreach (self::PUBLIC_ASSETS as $path => $url) {
            $this->downloadToDisk('public', $path, $url);
        }

        foreach (self::PRIVATE_ASSETS as $path => $url) {
            $this->downloadToDisk('private', $path, $url);
        }
    }

    private function downloadToDisk(string $disk, string $path, string $url): void
    {
        if (Storage::disk($disk)->exists($path)) {
            return;
        }

        $response = Http::timeout(90)
            ->retry(2, 500, throw: false)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
                'Referer' => 'https://www.pexels.com/',
            ])
            ->get($url);

        if ($response->successful()) {
            Storage::disk($disk)->put($path, $response->body());

            return;
        }

        $streamBody = $this->downloadViaStream($url);

        if ($streamBody === null) {
            throw new RuntimeException("Failed downloading demo asset [{$path}] from URL: {$url} (status: {$response->status()})");
        }

        Storage::disk($disk)->put($path, $streamBody);
    }

    private function downloadViaStream(string $url): ?string
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", [
                    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Referer: https://www.pexels.com/',
                ]),
                'timeout' => 90,
            ],
        ]);

        $result = @file_get_contents($url, false, $context);

        return $result === false ? null : $result;
    }
}
