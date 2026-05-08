<?php

namespace Tests\Feature\Api\V1;

use App\Domain\Job\Models\Job;
use App\Domain\Job\Models\JobCategory;
use App\Domain\Job\Models\JobTechnology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicJobApiTest extends TestCase
{
    use CreatesApiState;
    use RefreshDatabase;

    public function test_public_can_list_and_view_approved_jobs_and_catalogs(): void
    {
        $this->seedRoles();
        $category = JobCategory::factory()->create();
        JobTechnology::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        $job = Job::factory()->create(['category_id' => $category->id]);

        $this->getJson('/api/v1/jobs')->assertOk()->assertJsonPath('success', true);
        $this->getJson('/api/v1/jobs/'.$job->slug)->assertOk()->assertJsonPath('data.title', $job->title);
        $this->getJson('/api/v1/categories')->assertOk()->assertJsonPath('data.0.id', $category->id);
        $this->getJson('/api/v1/technologies')->assertOk()->assertJsonPath('data.0.slug', 'laravel');
    }
}
