<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database. Seeders must be safe to run repeatedly.
     */
    public function run(): void
    {
        $this->call(PublicSiteSeeder::class);
    }
}
