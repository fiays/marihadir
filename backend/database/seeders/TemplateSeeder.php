<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Template::create([
            'name' => 'Elegant Gold',
            'theme_key' => 'elegant',
        ]);

        \App\Models\Template::create([
            'name' => 'Minimalist White',
            'theme_key' => 'minimalist',
        ]);
    }
}
