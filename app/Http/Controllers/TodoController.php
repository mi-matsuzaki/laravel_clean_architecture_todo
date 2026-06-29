<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\Todo\DTOs\CreateTodoDTO;
use App\Application\Todo\DTOs\UpdateTodoDTO;
use App\Application\Todo\UseCases\CreateTodoUseCase;
use App\Application\Todo\UseCases\DeleteTodoUseCase;
use App\Application\Todo\UseCases\GetTodosUseCase;
use App\Application\Todo\UseCases\ToggleTodoUseCase;
use App\Application\Todo\UseCases\UpdateTodoUseCase;
use App\Http\Requests\CreateTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function __construct(
        private readonly GetTodosUseCase $getTodosUseCase,
        private readonly CreateTodoUseCase $createTodoUseCase,
        private readonly UpdateTodoUseCase $updateTodoUseCase,
        private readonly ToggleTodoUseCase $toggleTodoUseCase,
        private readonly DeleteTodoUseCase $deleteTodoUseCase,
    ) {}

    public function index(): View
    {
        $todos = $this->getTodosUseCase->execute();

        return view('todos.index', compact('todos'));
    }

    public function store(CreateTodoRequest $request): RedirectResponse
    {
        $this->createTodoUseCase->execute(
            new CreateTodoDTO($request->validated('title'))
        );

        return redirect()->route('todos.index')->with('success', 'タスクを追加しました。');
    }

    public function update(UpdateTodoRequest $request, int $id): RedirectResponse
    {
        $this->updateTodoUseCase->execute(
            new UpdateTodoDTO($id, $request->validated('title'))
        );

        return redirect()->route('todos.index')->with('success', 'タスクを更新しました。');
    }

    public function toggle(int $id): RedirectResponse
    {
        $this->toggleTodoUseCase->execute($id);

        return redirect()->route('todos.index');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->deleteTodoUseCase->execute($id);

        return redirect()->route('todos.index')->with('success', 'タスクを削除しました。');
    }
}
