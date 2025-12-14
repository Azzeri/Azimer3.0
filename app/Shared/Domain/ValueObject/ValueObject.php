<?php
namespace App\Shared\Domain\ValueObject;

/**
 * 
 * Abstrct class for Value Object
 */
abstract readonly class ValueObject
{
    /**
     * Check if Value Objects are equal
     *
     * @param ValueObject $other
     * @return void
     */
    abstract public function equals(self $other): bool;

    /**
     * Cast VO to string
     * 
     * @return void
     */
    abstract public function __toString(): string;
}