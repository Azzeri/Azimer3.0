<?php
namespace App\Security\User\Application\Query;

/**
 * Query to get details of a single user
 */
final readonly class GetSingleUser
{
    /**
     * Constructor
     */
    public function __construct(public string $id)
    {
    }
}
