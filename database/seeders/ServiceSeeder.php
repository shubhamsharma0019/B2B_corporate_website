<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('services')->insert([
            ['title' => 'POS Systems',        'slug' => 'pos-systems',        'short_description' => 'Modern POS solutions for QSR and TSR operators.',         'description' => 'We install, configure, and support leading POS platforms.',          'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['title' => 'Drive-Thru Headsets','slug' => 'drive-thru-headsets','short_description' => 'Crystal-clear drive-thru communication systems.',          'description' => 'We supply and service top-brand headset systems.',                  'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['title' => 'Digital Menu Boards','slug' => 'digital-menu-boards','short_description' => 'Dynamic signage updated in real time.',                    'description' => 'Update pricing and promotions across all locations instantly.',     'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['title' => 'AI Drive-Thru',      'slug' => 'ai-drive-thru',      'short_description' => 'AI-powered order taking for your drive-thru lane.',        'description' => 'Reduce labour costs and eliminate order errors 24/7.',              'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['title' => 'Security',           'slug' => 'security',           'short_description' => 'End-to-end security for restaurant environments.',          'description' => 'IP cameras, access control, and remote monitoring solutions.',      'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['title' => 'Cabling',            'slug' => 'cabling',            'short_description' => 'Structured cabling for new builds and renovations.',        'description' => 'Clean, code-compliant low-voltage installs done right.',            'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['title' => 'Consulting',         'slug' => 'consulting',         'short_description' => 'Vendor-neutral technology strategy and consulting.',        'description' => 'Make smarter decisions and reduce costs across your locations.',    'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);
    }
}