<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Todo\Entities\Todo;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TodoResource extends JsonResource
{
    public function __construct(private readonly Todo $todo)
    {
        parent::__construct($todo);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->todo->id()?->value(),
            'title' => $this->todo->title()->value(),
            'completed' => $this->todo->isCompleted(),
        ];
    }
}
