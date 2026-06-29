<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Todo\Repositories\TodoRepositoryInterface;
use App\Infrastructure\Todo\Repositories\EloquentTodoRepository;
use Illuminate\Support\ServiceProvider;

class TodoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            TodoRepositoryInterface::class,
            EloquentTodoRepository::class,
        );
    }
}
