<?php

namespace Database\Seeders;

use App\Support\LocalPageContent;
use Illuminate\Database\Seeder;

/** Dari and Pashto page texts and the product pages, for fresh installs. Runs after the page seeders. */
class LocalContentSeeder extends Seeder
{
    public function run(): void
    {
        LocalPageContent::publish();
    }
}
