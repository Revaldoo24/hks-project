<?php

namespace Database\Seeders;

use App\Models\ServiceCenter;
use App\Models\Subholding;
use Illuminate\Database\Seeder;

class ServiceCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subholdingIds = Subholding::query()->pluck('id', 'slug');

        $locations = [
            [
                'subholding_slug' => 'luminous-skin-labs',
                'center_type' => 'service_center',
                'name' => 'Luminous Care Center Jakarta',
                'city' => 'Jakarta',
                'address' => 'Jl. Gatot Subroto No. 88, Jakarta Selatan',
                'phone' => '+62 21 5000 1101',
                'maps_url' => 'https://maps.google.com',
                'operating_hours' => '09:00 - 18:00',
                'is_test_ride_available' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'subholding_slug' => 'luminous-skin-labs',
                'center_type' => 'service_center',
                'name' => 'Luminous Care Center Surabaya',
                'city' => 'Surabaya',
                'address' => 'Jl. Basuki Rahmat No. 31, Surabaya',
                'phone' => '+62 31 5000 1101',
                'maps_url' => 'https://maps.google.com',
                'operating_hours' => '09:00 - 17:00',
                'is_test_ride_available' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'subholding_slug' => 'velvet-color-cosmetics',
                'center_type' => 'service_center',
                'name' => 'Velvet Color Service Point Bandung',
                'city' => 'Bandung',
                'address' => 'Jl. Asia Afrika No. 25, Bandung',
                'phone' => '+62 22 5000 1102',
                'maps_url' => 'https://maps.google.com',
                'operating_hours' => '10:00 - 19:00',
                'is_test_ride_available' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'subholding_slug' => 'botanique-personal-care',
                'center_type' => 'service_center',
                'name' => 'Botanique Service Hub Medan',
                'city' => 'Medan',
                'address' => 'Jl. Sisingamangaraja No. 9, Medan',
                'phone' => '+62 61 5000 1103',
                'maps_url' => 'https://maps.google.com',
                'operating_hours' => '09:00 - 17:00',
                'is_test_ride_available' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'subholding_slug' => 'botanique-personal-care',
                'center_type' => 'ev_showroom',
                'name' => 'Aurora EV Showroom Jakarta',
                'city' => 'Jakarta',
                'address' => 'Jl. TB Simatupang No. 20, Jakarta Selatan',
                'phone' => '+62 21 5000 2201',
                'maps_url' => 'https://maps.google.com',
                'operating_hours' => '10:00 - 20:00',
                'is_test_ride_available' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'subholding_slug' => 'botanique-personal-care',
                'center_type' => 'ev_showroom',
                'name' => 'Aurora EV Showroom Semarang',
                'city' => 'Semarang',
                'address' => 'Jl. Pandanaran No. 14, Semarang',
                'phone' => '+62 24 5000 2201',
                'maps_url' => 'https://maps.google.com',
                'operating_hours' => '10:00 - 19:00',
                'is_test_ride_available' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($locations as $location) {
            $subholdingSlug = $location['subholding_slug'];
            unset($location['subholding_slug']);
            $location['subholding_id'] = $subholdingIds[$subholdingSlug] ?? null;

            ServiceCenter::query()->updateOrCreate(
                [
                    'name' => $location['name'],
                    'center_type' => $location['center_type'],
                ],
                $location
            );
        }
    }
}
