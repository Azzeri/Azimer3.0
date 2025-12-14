<?php
namespace App\Shared\Domain\ValueObject;

/**
 * Definition of value object length
 */
readonly class ValueObjectLength
{
    /**
     * @param int $min
     * @param int $max
     */
    public function __construct(private int $min, private int $max)
    {
    }

    /**
     * @return int
     */
    public function min(): int
    {
        return $this->min;
    }

    /**
     * @return int
     */
    public function max(): int
    {
        return $this->max;
    }
}