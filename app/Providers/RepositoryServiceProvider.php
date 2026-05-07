<?php

namespace App\Providers;

use App\Domain\Application\Repositories\ApplicationRepository;
use App\Domain\Application\Repositories\Contracts\ApplicationRepositoryInterface;
use App\Domain\Job\Repositories\Contracts\JobRepositoryInterface;
use App\Domain\Job\Repositories\JobRepository;
use App\Domain\User\Repositories\Contracts\UserRepositoryInterface;
use App\Domain\User\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(JobRepositoryInterface::class, JobRepository::class);
        $this->app->bind(ApplicationRepositoryInterface::class, ApplicationRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }
}
