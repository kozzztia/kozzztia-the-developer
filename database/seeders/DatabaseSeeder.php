<?php

namespace Database\Seeders;

use App\Support\ContentStore;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(ContentStore $content): void
    {
        $content->import();
    }
}
