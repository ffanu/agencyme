<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('demo:reset {--force : Run without confirmation}', function () {
    if (! $this->option('force')) {
        if (! $this->confirm('This will wipe the database and re-seed demo data. Continue?')) {
            $this->comment('Cancelled.');
            return;
        }
    }

    $this->call('migrate:fresh', [
        '--seed' => true,
        '--force' => true,
    ]);

    $this->info('Demo reset complete.');
})->purpose('Reset the database and seed demo content (for public demos).');
