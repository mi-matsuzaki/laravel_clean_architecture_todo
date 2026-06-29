<?php

declare(strict_types=1);

namespace App\Domain\Todo\ValueObjects;

use InvalidArgumentException;

final class TodoTitle
{
    private string $value;

    public function __construct(string $value)
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            throw new InvalidArgumentException('TodoTitle cannot be empty.');
        }
        if (mb_strlen($trimmed) > 255) {
            throw new InvalidArgumentException('TodoTitle cannot exceed 255 characters.');
        }
        $this->value = $trimmed;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
