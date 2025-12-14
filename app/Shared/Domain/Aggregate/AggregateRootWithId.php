<?php
namespace App\Shared\Domain\Aggregate;

use App\Shared\Domain\ValueObject\ValueObject;

/**
 * Common interface for aggregate roots having identifiers
 */
interface AggregateRootWithId
{
    /**
     * Get aggregate identifier
     * 
     * @return void
     */
    public function getId(): ?ValueObject;
}