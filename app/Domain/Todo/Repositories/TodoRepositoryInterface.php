<?php

declare(strict_types=1);

namespace App\Domain\Todo\Repositories;

use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\ValueObjects\TodoId;

interface TodoRepositoryInterface
{
    /** @return Todo[] */
    public function findAll(): array;

    public function findById(TodoId $id): ?Todo;

    public function save(Todo $todo): Todo;

    public function delete(TodoId $id): void;
}
