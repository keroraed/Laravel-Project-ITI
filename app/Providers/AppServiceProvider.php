<?php

namespace App\Providers;

use App\Domain\Job\Models\Job;
use App\Observers\JobObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    private static ?bool $meilisearchAvailable = null;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Job::observe(JobObserver::class);

        if ($this->shouldDisableJobSearchSyncing()) {
            Job::disableSearchSyncing();
        } else {
            Job::enableSearchSyncing();
        }
    }

    private function shouldDisableJobSearchSyncing(): bool
    {
        if (config('scout.driver') !== 'meilisearch') {
            return true;
        }

        $host = (string) config('scout.meilisearch.host');

        if ($host === '') {
            return true;
        }

        return ! $this->canReachMeilisearch($host, 0.2);
    }

    private function canReachMeilisearch(string $host, float $timeoutSeconds): bool
    {
        if (self::$meilisearchAvailable !== null) {
            return self::$meilisearchAvailable;
        }

        $parts = parse_url($host);

        if (!is_array($parts) || ($parts['host'] ?? '') === '') {
            self::$meilisearchAvailable = false;

            return false;
        }

        $scheme = $parts['scheme'] ?? 'http';
        $port = (int) ($parts['port'] ?? ($scheme === 'https' ? 443 : 80));

        $connection = @fsockopen($parts['host'], $port, $errno, $errstr, $timeoutSeconds);
        $available = $connection !== false;

        if (is_resource($connection)) {
            fclose($connection);
        }

        self::$meilisearchAvailable = $available;

        return $available;
    }
}
