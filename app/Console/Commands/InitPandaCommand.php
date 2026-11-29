<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

use function Laravel\Prompts\text;

#[Description('Customize starter-kit branding in .env')]
#[Signature('panda:init
        {--name= : The application name}
        {--url= : The application URL}')]
final class InitPandaCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $nameOption = $this->option('name');
        $urlOption = $this->option('url');

        $name = is_string($nameOption) && $nameOption !== ''
            ? $nameOption
            : ($this->input->isInteractive()
                ? text(label: 'Application name', default: 'Panda')
                : 'Panda');

        $url = is_string($urlOption) && $urlOption !== ''
            ? $urlOption
            : ($this->input->isInteractive()
                ? text(label: 'Application URL', default: 'http://localhost')
                : 'http://localhost');

        $envPath = base_path('.env');

        if (! File::exists($envPath)) {
            $this->components->warn('.env file not found. Skipping environment update.');

            return self::SUCCESS;
        }

        $content = File::get($envPath);
        $updated = $this->replaceEnvValue($content, 'APP_NAME', '"'.$name.'"');
        $updated = $this->replaceEnvValue($updated, 'APP_URL', $url);

        File::put($envPath, $updated);

        $this->components->info("Updated APP_NAME to \"{$name}\" and APP_URL to {$url}.");

        return self::SUCCESS;
    }

    private function replaceEnvValue(string $content, string $key, string $value): string
    {
        $pattern = "/^{$key}=.*$/m";

        if (preg_match($pattern, $content) === 1) {
            return (string) preg_replace($pattern, "{$key}={$value}", $content);
        }

        return $content.PHP_EOL."{$key}={$value}".PHP_EOL;
    }
}
