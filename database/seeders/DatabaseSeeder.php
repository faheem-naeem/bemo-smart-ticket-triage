<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\TicketSeeder; 

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TicketSeeder::class,
        ]);
    }
}
