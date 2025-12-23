<?php

namespace App\Security\User\Domain;

use App\Security\Role\Domain\Role;
use App\Security\User\Domain\Entity\UserRoot;
use App\Security\User\Domain\ValueObject\UserId;
use Database\Factories\UserFactory;
use Ecotone\Modelling\Attribute\Aggregate;
use Ecotone\Modelling\Attribute\IdentifierMethod;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[UseFactory(UserFactory::class)]
#[Aggregate()]
class User extends UserRoot
{
    /**
     * Register a new user
     * @return void
     */
    public static function register(): self
    {
        $new = new self();

        return $new;
    }
}
