<?php
namespace App\Security\User\Application\Api;

/**
 * Possible business use cases for system users
 */
enum UserUseCase: string
{
    case GET = 'security.user.get';
    case REGISTER = 'security.user.register';
}