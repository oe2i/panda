<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

it('updates APP_NAME and APP_URL in .env when running panda:init', function (): void {
    $envPath = base_path('.env');
    $original = File::exists($envPath) ? File::get($envPath) : null;

    File::put($envPath, "APP_NAME=\"Panda\"\nAPP_URL=http://localhost\n");

    try {
        $this->artisan('panda:init', [
            '--name' => 'Acme App',
            '--url' => 'https://acme.test',
        ])
            ->assertSuccessful();

        $updated = File::get($envPath);
        expect($updated)
            ->toContain('APP_NAME="Acme App"')
            ->toContain('APP_URL=https://acme.test');
    } finally {
        if ($original !== null) {
            File::put($envPath, $original);
        }
    }
});
