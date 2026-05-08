<?php

namespace Tests\Feature\Api\V1;

use App\Domain\Comment\Models\Comment;
use App\Domain\Job\Models\Job;
use App\Domain\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use CreatesApiState;
    use RefreshDatabase;

    public function test_admin_can_moderate_jobs_users_comments_and_stats(): void
    {
        $admin = $this->userWithRole('admin');
        $user = User::factory()->candidate()->create();
        $job = Job::factory()->pending()->create();
        $comment = Comment::factory()->create(['job_id' => $job->id]);
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/jobs')->assertOk();
        $this->putJson('/api/v1/admin/jobs/'.$job->id.'/approve')->assertOk()->assertJsonPath('data.status', 'approved');
        $this->getJson('/api/v1/admin/users')->assertOk();
        $this->deleteJson('/api/v1/admin/users/'.$user->id)->assertOk();
        $this->getJson('/api/v1/admin/comments')->assertOk();
        $this->deleteJson('/api/v1/admin/comments/'.$comment->id)->assertOk();
        $this->getJson('/api/v1/admin/stats')->assertOk();
    }
}
