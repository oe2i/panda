<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

#[Description('Initialize project configuration in .env')]
#[Signature('panda:init
        {--name= : The project name (PROJECT_NAME)}
        {--domain= : The project domain (PROJECT_DOMAIN)}
        {--email= : The project email (PROJECT_EMAIL)}
        {--db= : The database connection driver (sqlite, mysql, mariadb, pgsql, sqlsrv)}
        {--db-host= : The database host}
        {--db-port= : The database port}
        {--db-database= : The database name}
        {--db-username= : The database username}
        {--db-password= : The database password}
        {--ai-provider= : The AI provider (openai, gemini, anthropic)}
        {--ai-key= : The AI provider API key}')]
final class InitPandaCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $envPath = base_path('.env');
        $examplePath = base_path('.env.example');

        if (! File::exists($envPath)) {
            if (File::exists($examplePath)) {
                File::copy($examplePath, $envPath);
                $this->components->info('Created .env from .env.example.');
            } else {
                File::put($envPath, '');
                $this->components->info('Created empty .env file.');
            }
        }

        $name = $this->resolveOptionOrPrompt('name', 'Project name', 'Panda');
        $domain = $this->resolveOptionOrPrompt('domain', 'Project domain', 'panda.ao');
        $email = $this->resolveOptionOrPrompt('email', 'Project email', "hi@{$domain}");

        $dbDriver = $this->resolveDbDriver();

        $content = File::get($envPath);
        $updated = $this->replaceEnvValue($content, 'PROJECT_NAME', '"'.$name.'"');
        $updated = $this->replaceEnvValue($updated, 'PROJECT_DOMAIN', '"'.$domain.'"');
        $updated = $this->replaceEnvValue($updated, 'PROJECT_EMAIL', '"'.$email.'"');
        $updated = $this->replaceEnvValue($updated, 'DB_CONNECTION', $dbDriver);

        if ($dbDriver !== 'sqlite') {
            $defaultPort = match ($dbDriver) {
                'pgsql' => '5432',
                'sqlsrv' => '1433',
                default => '3306',
            };
            $defaultUser = match ($dbDriver) {
                'pgsql' => 'postgres',
                'sqlsrv' => 'sa',
                default => 'root',
            };
            $defaultDb = str($name)->slug('_')->toString() ?: 'laravel';

            $dbHost = $this->resolveOptionOrPrompt('db-host', 'Database host', '127.0.0.1');
            $dbPort = $this->resolveOptionOrPrompt('db-port', 'Database port', $defaultPort);
            $dbDatabase = $this->resolveOptionOrPrompt('db-database', 'Database name', $defaultDb);
            $dbUsername = $this->resolveOptionOrPrompt('db-username', 'Database username', $defaultUser);
            $dbPassword = $this->resolvePasswordOptionOrPrompt('db-password', 'Database password');

            $updated = $this->replaceEnvValue($updated, 'DB_HOST', $dbHost);
            $updated = $this->replaceEnvValue($updated, 'DB_PORT', $dbPort);
            $updated = $this->replaceEnvValue($updated, 'DB_DATABASE', $dbDatabase);
            $updated = $this->replaceEnvValue($updated, 'DB_USERNAME', $dbUsername);
            $updated = $this->replaceEnvValue($updated, 'DB_PASSWORD', $dbPassword);
        }

        $aiConfig = $this->resolveAiConfig();
        if ($aiConfig !== null) {
            $updated = $this->replaceEnvValue($updated, $aiConfig['env_key'], $aiConfig['api_key']);
        }

        File::put($envPath, $updated);

        $this->components->info("Updated .env for \"{$name}\" ({$domain}) with {$dbDriver} database.");

        return self::SUCCESS;
    }

    private function resolveOptionOrPrompt(string $option, string $label, string $default): string
    {
        $value = $this->option($option);

        if (is_string($value) && $value !== '') {
            return $value;
        }

        return $this->input->isInteractive()
            ? text(label: $label, default: $default)
            : $default;
    }

    private function resolvePasswordOptionOrPrompt(string $option, string $label): string
    {
        $value = $this->option($option);

        if (is_string($value)) {
            return $value;
        }

        return $this->input->isInteractive()
            ? password(label: $label)
            : '';
    }

    private function resolveDbDriver(): string
    {
        $value = $this->option('db');

        if (is_string($value) && $value !== '') {
            return $value;
        }

        if (! $this->input->isInteractive()) {
            return 'sqlite';
        }

        return (string) select(
            label: 'Database driver',
            options: [
                'sqlite' => 'SQLite',
                'mysql' => 'MySQL',
                'mariadb' => 'MariaDB',
                'pgsql' => 'PostgreSQL',
                'sqlsrv' => 'SQL Server',
            ],
            default: 'sqlite',
        );
    }

    /**
     * @return array{env_key: string, api_key: string}|null
     */
    private function resolveAiConfig(): ?array
    {
        $providerOption = $this->option('ai-provider');
        $keyOption = $this->option('ai-key');

        if (is_string($providerOption) && $providerOption !== '') {
            $envKey = $this->aiEnvKeyForProvider($providerOption);
            $apiKey = is_string($keyOption) ? $keyOption : ($this->input->isInteractive() ? password(label: "{$envKey}") : '');

            return $apiKey !== '' ? ['env_key' => $envKey, 'api_key' => $apiKey] : null;
        }

        if (! $this->input->isInteractive() || ! confirm(label: 'Configure an AI provider now?', default: false)) {
            return null;
        }

        $provider = (string) select(
            label: 'AI provider',
            options: [
                'gemini' => 'Gemini',
                'openai' => 'OpenAI',
                'anthropic' => 'Anthropic',
            ],
            default: 'gemini',
        );

        $envKey = $this->aiEnvKeyForProvider($provider);
        $apiKey = password(label: $envKey);

        return $apiKey !== '' ? ['env_key' => $envKey, 'api_key' => $apiKey] : null;
    }

    private function aiEnvKeyForProvider(string $provider): string
    {
        return match (strtolower($provider)) {
            'gemini' => 'GEMINI_API_KEY',
            'anthropic' => 'ANTHROPIC_API_KEY',
            default => 'OPENAI_API_KEY',
        };
    }

    private function replaceEnvValue(string $content, string $key, string $value): string
    {
        $pattern = "/^#?\s*{$key}=.*$/m";

        if (preg_match($pattern, $content) === 1) {
            return (string) preg_replace($pattern, "{$key}={$value}", $content);
        }

        return $content.PHP_EOL."{$key}={$value}".PHP_EOL;
    }
}
