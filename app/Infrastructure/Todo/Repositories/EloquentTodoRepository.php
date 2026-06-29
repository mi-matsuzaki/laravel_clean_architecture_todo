<?php

declare(strict_types=1);

namespace App\Infrastructure\Todo\Repositories;

use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\Repositories\TodoRepositoryInterface;
use App\Domain\Todo\ValueObjects\TodoId;
use App\Infrastructure\Todo\Models\TodoEloquentModel;

class EloquentTodoRepository implements TodoRepositoryInterface
{
    public function findAll(): array
    {
        return TodoEloquentModel::orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($model) => $this->toEntity($model))
            ->toArray();
    }

    public function findById(TodoId $id): ?Todo
    {
        $model = TodoEloquentModel::find($id->value());

        if ($model === null) {
            return null;
        }

        return $this->toEntity($model);
    }

    public function save(Todo $todo): Todo
    {
        if ($todo->id() === null) {
            $model = TodoEloquentModel::create([
                'title' => $todo->title()->value(),
                'completed' => $todo->isCompleted(),
            ]);
        } else {
            $model = TodoEloquentModel::findOrFail($todo->id()->value());
            $model->update([
                'title' => $todo->title()->value(),
                'completed' => $todo->isCompleted(),
            ]);
            $model->refresh();
        }

        return $this->toEntity($model);
    }

    public function delete(TodoId $id): void
    {
        TodoEloquentModel::destroy($id->value());
    }

    private function toEntity(TodoEloquentModel $model): Todo
    {
        return Todo::reconstruct(
            $model->id,
            $model->title,
            (bool) $model->completed,
        );
    }
}
