<?php

namespace App\Domain\Job\Filters;

use App\Support\QueryFilters\Filterable;
use Illuminate\Database\Eloquent\Builder;

class JobFilter
{
    use Filterable;

    protected function pipes(array $filters): array
    {
        return [
            fn (Builder $query, \Closure $next) => $next($query->when($filters['category'] ?? null, fn (Builder $q, $value) => $q->byCategory($value))),
            fn (Builder $query, \Closure $next) => $next($query->when($filters['technology'] ?? null, fn (Builder $q, $value) => $q->whereHas('technologies', fn (Builder $tech) => $tech->where('slug', $value)->orWhere('name', $value)))),
            fn (Builder $query, \Closure $next) => $next($query->when($filters['location'] ?? null, fn (Builder $q, $value) => $q->where('location', 'like', "%{$value}%"))),
            fn (Builder $query, \Closure $next) => $next($query->when($filters['work_type'] ?? null, fn (Builder $q, $value) => $q->where('work_type', $value))),
            fn (Builder $query, \Closure $next) => $next($query->when($filters['experience_level'] ?? null, fn (Builder $q, $value) => $q->where('experience_level', $value))),
            fn (Builder $query, \Closure $next) => $next($query->when($filters['salary_min'] ?? null, fn (Builder $q, $value) => $q->where('salary_max', '>=', $value))),
            fn (Builder $query, \Closure $next) => $next($query->when($filters['status'] ?? null, fn (Builder $q, $value) => $q->where('status', $value))),
        ];
    }
}
