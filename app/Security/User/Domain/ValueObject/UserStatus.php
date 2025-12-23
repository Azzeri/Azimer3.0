<?php
namespace App\Security\User\Domain\ValueObject;

/**
 * Possible lifecycle statuses of a user
 */
enum UserStatus: string
{
    case ACTIVE = 'Active';
    case INACTIVE = 'Inactive';
}