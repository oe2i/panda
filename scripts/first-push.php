<?php

declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

use Laravel\Prompts\Prompt;
use Laravel\Prompts\TextPrompt;

use function Laravel\Prompts\error;
use function Laravel\Prompts\info;
use function Laravel\Prompts\text;

Prompt::fallbackWhen(PHP_OS_FAMILY === 'Windows');

TextPrompt::fallbackUsing(function (TextPrompt $prompt): string {
    while (true) {
        echo $prompt->label.': ';
        $value = trim((string) fgets(STDIN));

        if ($prompt->required && $value === '') {
            echo "Required.\n";

            continue;
        }

        if ($prompt->validate !== null) {
            $validationError = ($prompt->validate)($value);
            if ($validationError !== null) {
                echo $validationError."\n";

                continue;
            }
        }

        return $value;
    }
});

$repoUrl = text(
    label: 'Repository URL (e.g. https://github.com/username/repo.git)',
    placeholder: 'https://github.com/username/repo.git',
    required: true,
    validate: fn (string $value): ?string => str_starts_with($value, 'http') || str_starts_with($value, 'git@')
        ? null
        : 'Please enter a valid HTTPS or SSH repository URL.',
);

$run = static function (string $command): int {
    passthru($command, $exitCode);

    return $exitCode;
};

exec('git remote get-url origin 2>NUL', $output, $hasOrigin);

$remoteCommand = $hasOrigin === 0
    ? sprintf('git remote set-url origin %s', escapeshellarg($repoUrl))
    : sprintf('git remote add origin %s', escapeshellarg($repoUrl));

if ($run($remoteCommand) !== 0) {
    error('Failed to configure remote origin.');
    exit(1);
}

info('Pushing main branch first...');
if ($run('git push -u origin main') !== 0) {
    error('Failed to push main branch.');
    exit(1);
}

info('Pushing spartan branch...');
if ($run('git push -u origin spartan') !== 0) {
    error('Failed to push spartan branch.');
    exit(1);
}

info('Done! main is set as the default branch and spartan has been pushed.');
