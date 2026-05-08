<?php

namespace Tests\Feature\Api\V1;

use App\Domain\Comment\Models\Comment;
use App\Domain\Job\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SharedCommentApiTest extends TestCase
{
    use CreatesApiState;
    use RefreshDatabase;

    public function test_authenticated_user_can_create_list_and_delete_own_comment(): void
    {
        $candidate = $this->userWithRole('candidate');
        $job = Job::factory()->create();
        Comment::factory()->create(['job_id' => $job->id, 'is_approved' => true]);
        Sanctum::actingAs($candidate);

        $this->getJson('/api/v1/jobs/'.$job->id.'/comments')->assertOk();

        $created = $this->postJson('/api/v1/jobs/'.$job->id.'/comments', [
            'body' => 'Is relocation supported?',
        ])->assertCreated();

        $this->deleteJson('/api/v1/comments/'.$created->json('data.id'))->assertOk();
    }
}
