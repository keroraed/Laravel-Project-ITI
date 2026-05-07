<?php

namespace App\Providers;

use App\Domain\Application\Models\Application;
use App\Domain\Comment\Models\Comment;
use App\Domain\Job\Models\Job;
use App\Policies\ApplicationPolicy;
use App\Policies\CommentPolicy;
use App\Policies\JobPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Job::class => JobPolicy::class,
        Application::class => ApplicationPolicy::class,
        Comment::class => CommentPolicy::class,
    ];
}
