<?php

namespace Tests\Feature\Api\V1;

use App\Domain\Application\Models\Application;
use App\Domain\Job\Models\JobCategory;
use App\Domain\Job\Models\JobTechnology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EmployerApiTest extends TestCase
{
    use CreatesApiState;
    use RefreshDatabase;

    public function test_employer_can_manage_jobs_applications_analytics_and_payments(): void
    {
        $employer = $this->userWithRole('employer');
        $category = JobCategory::factory()->create();
        $technology = JobTechnology::factory()->create();
        Sanctum::actingAs($employer);

        $this->putJson('/api/v1/employer/profile', [
            'company_name' => 'Acme',
            'industry' => 'Software',
        ])->assertOk();

        $created = $this->postJson('/api/v1/employer/jobs', [
            'category_id' => $category->id,
            'title' => 'Laravel API Engineer',
            'description' => 'Build APIs.',
            'location' => 'Remote',
            'work_type' => 'remote',
            'experience_level' => 'senior',
            'technology_ids' => [$technology->id],
        ])->assertCreated();

        $jobId = $created->json('data.id');
        $application = Application::factory()->create(['job_id' => $jobId]);

        $this->getJson('/api/v1/employer/jobs')->assertOk();
        $this->getJson('/api/v1/employer/jobs/'.$jobId)->assertOk();
        $this->getJson('/api/v1/employer/jobs/'.$jobId.'/applications')->assertOk();
        $this->putJson('/api/v1/employer/applications/'.$application->id, ['status' => 'accepted'])->assertOk();
        $this->postJson('/api/v1/employer/payments/'.$application->id, ['gateway' => 'stripe'])->assertAccepted();
        $this->getJson('/api/v1/employer/analytics')->assertOk();
        $this->getJson('/api/v1/employer/analytics/'.$jobId)->assertOk();
    }
}
