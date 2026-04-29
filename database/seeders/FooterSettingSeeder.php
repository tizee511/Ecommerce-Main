<?php

namespace Database\Seeders;

use App\Models\FooterSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FooterSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('footer_settings')->delete();
        FooterSetting::create([
            'logo' => 'public\uploads\media_67926f85da60c.png',
            'phone' => '784392285',
            'email' => 'nashwanqiad@gmail.com',
            'address' => 'اليمن , صنعاء, شملان  ',
            'copyright' => '© 2026 جميع الحقوق محفوظة.',
            'social_links' => json_encode([
                'facebook' => 'https://facebook.com',
                'twitter' => 'https://twitter.com',
                'instagram' => 'https://instagram.com',
            ]),
            'useful_links' => json_encode([
                'Privacy Policy' => 'https://example.com/privacy',
                'Terms of Service' => 'https://example.com/terms',
            ]),
            'useful_links_title' => 'Useful Links',
        ]);
    }
}





// use Illuminate\Database\Seeder;
// use App\Models\FooterSetting;

// class FooterSettingSeeder extends Seeder
// {
//     public function run()
//     {
//         FooterSetting::create([
//             'logo' => 'path/to/logo.png',
//             'phone' => '123-456-789',
//             'email' => 'info@example.com',
//             'address' => '123 Main St, City, Country',
//             'copyright' => '© 2023 Your Company. All rights reserved.',
//             'social_links' => json_encode([
//                 'facebook' => 'https://facebook.com',
//                 'twitter' => 'https://twitter.com',
//                 'instagram' => 'https://instagram.com',
//             ]),
//             'useful_links' => json_encode([
//                 'Privacy Policy' => 'https://example.com/privacy',
//                 'Terms of Service' => 'https://example.com/terms',
//             ]),
//             'useful_links_title' => 'Useful Links',
//         ]);
//     }
// }