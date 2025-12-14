<?php

namespace App\Shared\Domain\ValueObject;

/**
 * Abstract class for Value Objects based on a string value
 */
abstract readonly class StringValueObject extends ValueObject
{
    /**
     * @param string $value
     */
    private function __construct(
        protected string $value
    ) {
        $this->assert($value);
    }

    /**
     * Assert that the provided value is valid
     *
     * @param string $value
     * @return void
     */
    abstract protected function assert(string $value): void;

    /**
     * Create  new instance based on string
     *
     * @param string $value
     * @return static
     */
    public static function fromString(string $value): static
    {
        return new static($value);
    }

    /**
     * Get value
     *
     * @return string
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * @inheritDoc
     * @param StringValueObject $other
     */
    public function equals(ValueObject $other): bool
    {
        return static::class === $other::class
            && $this->value === $other->value();
    }

    /**
     * @inheritDoc
     */
    public function __toString(): string
    {
        return $this->value;
    }
}
