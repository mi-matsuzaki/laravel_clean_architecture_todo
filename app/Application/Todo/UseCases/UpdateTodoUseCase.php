<?php

declare(strict_types=1);

namespace App\Application\Todo\UseCases;

use App\Application\Todo\DTOs\UpdateTodoDTO;
use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\Repositories\TodoRepositoryInterface;
use App\Domain\Todo\ValueObjects\TodoId;
use RuntimeException;

class UpdateTodoUseCase
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
    ) {}

    public function execute(UpdateTodoDTO $dto): Todo
    {
        $todo = $this->repository->findById(new TodoId($dto->id));

        if ($todo === null) {
            throw new RuntimeException("Todo with id {$dto->id} not found.");
        }

        $todo->changeTitle($dto->title);

        return $this->repository->save($todo);
    }
}
