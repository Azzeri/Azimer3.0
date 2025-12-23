<?php

namespace App\Security\User\Domain\Entity;

use App\Security\Role\Domain\Role;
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

class UserRoot extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * @inheritDoc
     */
    #[IdentifierMethod(identifierPropertyName: "id")]
    public function getId(): ?UserId
    {
        return UserId::fromString((string) $this->id);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // personalData:first name, last name, phone number, authData: email, password, 
    // others: unitId, roles, status

    // teraz:
    // register
    // syncRoles

    // później:
    // change password
    // reassign 
    // activate
    // changepersonaldata
    // deactivate


}
