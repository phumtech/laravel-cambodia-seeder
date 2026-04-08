<?php

namespace Phumtech\CambodiaSeeder\Console;

use Illuminate\Console\Command;

class SeedCommand extends Command
{
    protected $signature = 'cambodia:seed';
    protected $description = 'Seed Cambodia geography';

    public function handle()
    {
        $this->call('db:seed', [
            '--class' => \Phumtech\CambodiaSeeder\Database\Seeders\CambodiaSeeder::class
        ]);

        $this->info('✅ Cambodia seeded successfully');
    }
}