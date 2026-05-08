<?php

namespace Tests\Feature\Api\V1;

use App\Domain\Job\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CandidateApiTest extends TestCase
{
    use CreatesApiState;
    use RefreshDatabase;

    public function test_candidate_profile_and_application_flow(): void
    {
        $candidate = $this->userWithRole('candidate');
        $job = Job::factory()->create();
        Sanctum::actingAs($candidate);

        $this->getJson('/api/v1/candidate/profile')->assertOk();

        $this->putJson('/api/v1/candidate/profile', [
            'headline' => 'Backend Engineer',
            'experience_years' => 5,
        ])->assertOk()->assertJsonPath('data.profile.headline', 'Backend Engineer');

        $this->postJson('/api/v1/candidate/applications/'.$job->id, [
            'cover_letter' => 'I would be a good fit.',
            'contact_email' => 'candidate@example.com',
        ])->assertCreated();

        $this->getJson('/api/v1/candidate/applications')->assertOk();
        $this->getJson('/api/v1/candidate/notifications')->assertOk();
    }
}
