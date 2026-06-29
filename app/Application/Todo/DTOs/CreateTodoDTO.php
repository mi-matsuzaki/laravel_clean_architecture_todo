<?php

declare(strict_types=1);

namespace App\Application\Todo\DTOs;

final class CreateTodoDTO
{
    public function __construct(
        public readonly string $title,
    ) {}
}
