<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('portfolio:export {path? : Output JSON file}')]
#[Description('Export config/portfolio.php to a static JSON file consumed by the Vue frontend')]
class ExportPortfolio extends Command
{
    public function handle(): int
    {
        $path = $this->argument('path') ?: base_path('../frontend/src/data/content.json');
        @mkdir(dirname($path), 0777, true);
        file_put_contents($path, json_encode(config('portfolio'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
        $this->info("Exported to {$path}");

        return self::SUCCESS;
    }
}
