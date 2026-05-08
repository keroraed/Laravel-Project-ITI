<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use CreatesApiState;
    use RefreshDatabase;

    public function test_candidate_can_register_login_and_read_me(): void
    {
        $this->seedRoles();

        $register = $this->postJson('/api/v1/auth/register/candidate', [
            'name' => 'Candidate One',
            'email' => 'candidate@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'headline' => 'Laravel Developer',
        ]);

        $register->assertCreated()->assertJsonPath('success', true)->assertJsonStructure(['data' => ['token']]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'candidate@example.com',
            'password' => 'password123',
        ]);

        $token = $login->assertOk()->json('data.token');

        $this->withToken($token)->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.role', 'candidate');
    }

    public function test_employer_can_register(): void
    {
        $this->seedRoles();

        $this->postJson('/api/v1/auth/register/employer', [
            'name' => 'Employer One',
            'email' => 'employer@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'company_name' => 'Acme',
        ])->assertCreated()->assertJsonPath('data.user.role', 'employer');
    }
}
