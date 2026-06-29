<?php

declare(strict_types=1);

namespace App\Application\Todo\UseCases;

use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\Repositories\TodoRepositoryInterface;
use App\Domain\Todo\ValueObjects\TodoId;
use RuntimeException;

class ToggleTodoUseCase
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
    ) {}

    public function execute(int $id): Todo
    {
        $todo = $this->repository->findById(new TodoId($id));

        if ($todo === null) {
            throw new RuntimeException("Todo with id {$id} not found.");
        }

        $todo->toggleCompleted();

        return $this->repository->save($todo);
    }
}
