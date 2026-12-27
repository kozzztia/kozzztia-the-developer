<?php

namespace App\Console\Commands;

use App\Support\ContentStore;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('content:import')]
#[Description('Залити контент із папки content у базу (після git pull)')]
class ContentImport extends Command
{
    public function handle(ContentStore $content): int
    {
        $content->import();
        $this->components->info('Контент із папки content у базі.');

        return self::SUCCESS;
    }
}
