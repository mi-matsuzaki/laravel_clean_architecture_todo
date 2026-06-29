<?php

declare(strict_types=1);

namespace App\Domain\Todo\Entities;

use App\Domain\Todo\ValueObjects\TodoId;
use App\Domain\Todo\ValueObjects\TodoTitle;

class Todo
{
    private ?TodoId $id;
    private TodoTitle $title;
    private bool $completed;

    public function __construct(
        TodoTitle $title,
        bool $completed = false,
        ?TodoId $id = null,
    ) {
        $this->title = $title;
        $this->completed = $completed;
        $this->id = $id;
    }

    public static function create(string $title): self
    {
        return new self(new TodoTitle($title));
    }

    public static function reconstruct(int $id, string $title, bool $completed): self
    {
        return new self(
            new TodoTitle($title),
            $completed,
            new TodoId($id),
        );
    }

    public function id(): ?TodoId
    {
        return $this->id;
    }

    public function title(): TodoTitle
    {
        return $this->title;
    }

    public function isCompleted(): bool
    {
        return $this->completed;
    }

    public function changeTitle(string $newTitle): void
    {
        $this->title = new TodoTitle($newTitle);
    }

    public function complete(): void
    {
        $this->completed = true;
    }

    public function incomplete(): void
    {
        $this->completed = false;
    }

    public function toggleCompleted(): void
    {
        $this->completed = !$this->completed;
    }
}
