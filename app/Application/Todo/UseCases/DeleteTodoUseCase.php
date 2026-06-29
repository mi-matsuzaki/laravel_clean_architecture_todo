<?php

declare(strict_types=1);

namespace App\Application\Todo\UseCases;

use App\Domain\Todo\Repositories\TodoRepositoryInterface;
use App\Domain\Todo\ValueObjects\TodoId;
use RuntimeException;

class DeleteTodoUseCase
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
    ) {}

    public function execute(int $id): void
    {
        $todoId = new TodoId($id);

        if ($this->repository->findById($todoId) === null) {
            throw new RuntimeException("Todo with id {$id} not found.");
        }

        $this->repository->delete($todoId);
    }
}
