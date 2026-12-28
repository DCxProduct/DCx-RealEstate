<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteDefaultsSeeder extends Seeder
{
    public function run(): void
    {
        $timestamps = ['created_at' => now(), 'updated_at' => now()];

        DB::table('settings')->insertOrIgnore(array_merge($timestamps, [
            'id' => 1,
            'currency_code' => 'USD',
            'currency_symbol' => '$',
            'verified_properties_only' => 'yes',
            'per_page_results' => 20,
            'average_price_radius' => 5000,
            'trial_period' => 14,
            'footer_type' => 'footer1',
            'stripe_status' => 'inactive',
            'telegram_bot' => '[]',
            'facebook_groups' => '[]',
        ]));

        if (DB::connection()->getDriverName() === 'pgsql') {
            // Explicit singleton IDs must not leave PostgreSQL sequences behind.
            foreach (['settings'] as $table) {
                DB::statement("SELECT setval(pg_get_serial_sequence('{$table}', 'id'), (SELECT MAX(id) FROM {$table}), true)");
            }
        }
    }
}
