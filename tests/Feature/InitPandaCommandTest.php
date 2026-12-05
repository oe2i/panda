<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

it('updates PROJECT_NAME, PROJECT_DOMAIN, PROJECT_EMAIL, and database settings in .env when running panda:init', function (): void {
    $envPath = base_path('.env');
    $original = File::exists($envPath) ? File::get($envPath) : null;

    File::put($envPath, "PROJECT_NAME=\"Panda\"\nPROJECT_DOMAIN=\"panda.ao\"\nPROJECT_EMAIL=\"hi@\${PROJECT_DOMAIN}\"\nDB_CONNECTION=sqlite\n# DB_HOST=127.0.0.1\n# DB_PORT=3306\n# DB_DATABASE=laravel\n# DB_USERNAME=root\n# DB_PASSWORD=\n");

    try {
        $this->artisan('panda:init', [
            '--name' => 'Acme App',
            '--domain' => 'acme.test',
            '--email' => 'hello@acme.test',
            '--db' => 'mysql',
            '--db-host' => '127.0.0.1',
            '--db-port' => '3306',
            '--db-database' => 'acme_db',
            '--db-username' => 'acme_user',
            '--db-password' => 'secret',
            '--ai-provider' => 'gemini',
            '--ai-key' => 'test-gemini-key',
        ])
            ->assertSuccessful();

        $updated = File::get($envPath);
        expect($updated)
            ->toContain('PROJECT_NAME="Acme App"')
            ->toContain('PROJECT_DOMAIN="acme.test"')
            ->toContain('PROJECT_EMAIL="hello@acme.test"')
            ->toContain('DB_CONNECTION=mysql')
            ->toContain('DB_HOST=127.0.0.1')
            ->toContain('DB_PORT=3306')
            ->toContain('DB_DATABASE=acme_db')
            ->toContain('DB_USERNAME=acme_user')
            ->toContain('DB_PASSWORD=secret')
            ->toContain('GEMINI_API_KEY=test-gemini-key');
    } finally {
        if ($original !== null) {
            File::put($envPath, $original);
        }
    }
});

it('creates .env from .env.example if .env does not exist', function (): void {
    $envPath = base_path('.env');
    $original = File::exists($envPath) ? File::get($envPath) : null;

    if (File::exists($envPath)) {
        File::delete($envPath);
    }

    try {
        $this->artisan('panda:init', [
            '--name' => 'New App',
            '--domain' => 'newapp.test',
            '--email' => 'hi@newapp.test',
            '--db' => 'sqlite',
        ])
            ->expectsConfirmation('Configure an AI provider now?', 'no')
            ->assertSuccessful();

        expect(File::exists($envPath))->toBeTrue();
        expect(File::get($envPath))
            ->toContain('PROJECT_NAME="New App"')
            ->toContain('PROJECT_DOMAIN="newapp.test"')
            ->toContain('PROJECT_EMAIL="hi@newapp.test"')
            ->toContain('DB_CONNECTION=sqlite');
    } finally {
        if ($original !== null) {
            File::put($envPath, $original);
        }
    }
});
