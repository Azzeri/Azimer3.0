<?php
namespace App\Security\Role\Domain;

use App\Security\Resource\Domain\Resource;
use App\Security\User\Domain\User;
use Database\Factories\RoleFactory;
use Ecotone\Modelling\Attribute\Aggregate;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// #[Aggregate()]
#[UseFactory(RoleFactory::class)]
class Role extends Model
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function resources()
    {
        return $this->belongsToMany(Resource::class);
    }
}
