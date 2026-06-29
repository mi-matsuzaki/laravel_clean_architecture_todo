<?php

declare(strict_types=1);

namespace App\Application\Todo\UseCases;

use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\Repositories\TodoRepositoryInterface;

class GetTodosUseCase
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
    ) {}

    /** @return Todo[] */
    public function execute(): array
    {
        return $this->repository->findAll();
    }
}
