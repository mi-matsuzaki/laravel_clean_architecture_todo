<?php

declare(strict_types=1);

namespace App\Application\Todo\UseCases;

use App\Application\Todo\DTOs\CreateTodoDTO;
use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\Repositories\TodoRepositoryInterface;

class CreateTodoUseCase
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
    ) {}

    public function execute(CreateTodoDTO $dto): Todo
    {
        $todo = Todo::create($dto->title);

        return $this->repository->save($todo);
    }
}
