<?php
namespace App\Security\User\Application\Query\Dto;

/**
 * Query model representing a single system user
 */
final readonly class UserQueryModel
{
    /**
     * Summary of __construct
     * @param string $id
     * @param string $firstName
     * @param string $status
     * @param string[] $roles
     * @param string[] $resources
     */
    public function __construct(
        public string $id,
        public string $firstName,
        public string $status,
        public array $roles,
        public array $resources,
    ) {
    }
}