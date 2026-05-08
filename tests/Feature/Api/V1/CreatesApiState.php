<?php

namespace Tests\Feature\Api\V1;

use App\Domain\User\Models\User;
use Spatie\Permission\Models\Role;

trait CreatesApiState
{
    protected function seedRoles(): void
    {
        foreach (['admin', 'employer', 'candidate'] as $role) {
            Role::findOrCreate($role);
        }
    }

    protected function userWithRole(string $role): User
    {
        $this->seedRoles();

        $user = User::factory()->state(['role' => $role])->create();
        $user->assignRole($role);

        return $user;
    }
}
