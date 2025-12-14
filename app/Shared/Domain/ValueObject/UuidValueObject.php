<?php

namespace App\Shared\Domain\ValueObject;

use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

/**
 * Abstract class for Value Objects based on a UUID value
 */
abstract readonly class UuidValueObject extends ValueObject
{
    /**
     * @param UuidInterface $value
     */
    private function __construct(
        protected UuidInterface $value
    ) {
    }

    /**
     * Create a new instance based on string
     * 
     * @param string $value
     * @return UuidValueObject
     */
    public static function fromString(string $value): static
    {
        return new static(Uuid::fromString($value));
    }

    /**
     * Create a new instance based on UUID
     * 
     * @param UuidInterface $value
     * @return UuidValueObject
     */
    public static function fromUuid(UuidInterface $value): static
    {
        return new static($value);
    }

    /**
     * Generate a new UUID
     *
     * @return UuidValueObject
     */
    public static function generate(): static
    {
        return new static(Uuid::uuid4());
    }

    /**
     * Get value
     * 
     * @return UuidInterface
     */
    final public function value(): UuidInterface
    {
        return $this->value;
    }

    /**
     * @inheritDoc
     * @param UuidValueObject $other
     * @return bool
     */
    final public function equals(ValueObject $other): bool
    {
        return static::class === $other::class
            && $this->value->equals($other->value());
    }

    /**
     * Cast to string
     * 
     * @return string
     */
    final public function __toString(): string
    {
        return $this->value->toString();
    }
}
