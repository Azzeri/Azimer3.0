<?php
namespace App\Shared\Domain\ValueObject;

use App\Shared\Domain\Exception\InvalidDataException;

/**
 * Abstract class for string based value objects that should have minimum and maximum length specified
 */
abstract readonly class BoundedStringValueObject extends StringValueObject
{
    /**
     * Get VO length data
     * @return void
     */
    abstract protected function length(): ValueObjectLength;

    /**
     * @inheritDoc
     * Assert length of a string
     * @throws InvalidDataException
     * @return void
     */
    protected function assert(string $value): void
    {
        $length = mb_strlen($value);

        if ($length < $this->length()->min()) {
            throw new InvalidDataException(
                sprintf('Value must be at least %d characters', $this->length()->min())
            );
        }

        if ($length > $this->length()->max()) {
            throw new InvalidDataException(
                sprintf('Value must be at most %d characters', $this->length()->max())
            );
        }
    }
}
