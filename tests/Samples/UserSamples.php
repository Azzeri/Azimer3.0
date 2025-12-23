<?php
namespace Tests\Samples;

use App\Security\Resource\Domain\Resource;
use App\Security\Role\Domain\Role;
use App\Security\User\Domain\User;

/**
 * Test samples related to users
 */
final readonly class UserSamples
{
    /**
     * Get user with specified resources
     * @param string[] $resources
     * @return void
     */
    public static function getUserWithResources(array $resources): User
    {
        $user = User::factory()->create();
        $role = Role::factory()->create();
        $resourceModels = collect($resources)
            ->map(fn(string $name) => Resource::create(['name' => $name]));

        $role->resources()->sync($resourceModels->pluck('id'));
        $user->roles()->attach($role->id);

        return $user;
    }
}