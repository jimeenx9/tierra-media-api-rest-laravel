<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RegionsSeeder::class,
            RealmsSeeder::class,
            HeroesSeeder::class,
            CreaturesSeeder::class,
            ArtifactsSeeder::class,
            ArtifactHeroSeeder::class,
        ]);
    }
}
