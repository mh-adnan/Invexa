<?php

namespace Database\Seeders;

use App\Models\BusinessSetting;
use Illuminate\Database\Seeder;

class BusinessSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'business_name' => 'Invexa',
            'primary' => '#707bff',
            'primary_light' => '#eef2ff',
            'primary_dark_text' => '#a5b4fc',
            'secondary' => '#eef2ff',
            'sidebar_rail_bg' => '#707bff',
            'sidebar_rail_bg_dark' => '#707bff',
            'sidebar_icon_color' => '#ffffffff',
            'sidebar_icon_color_dark' => '#ffffffff',
            'contact_email' => 'support@invexa.com',
            'contact_phone' => '+1 (555) 123-4567',
            'contact_address' => '123 Inventory Lane, Tech City, CA 94043',
            'logo_url' => 'branding/B7reFovhXu2joBAlHTv3TltdI.webp',
            'favicon_url' => 'branding/B7reFovhXu2joBAlHTv3TltdI.webp',
        ];

        foreach ($settings as $key => $value) {
            BusinessSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
            );
        }
    }
}