<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo アプリ</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            padding: 40px 16px;
        }
        .container {
            max-width: 640px;
            margin: 0 auto;
        }
        h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 24px;
            text-align: center;
        }
        .alert {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            padding: 20px;
            margin-bottom: 20px;
        }
        .form-row {
            display: flex;
            gap: 8px;
        }
        input[type="text"] {
            flex: 1;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 1rem;
            outline: none;
            transition: border-color .2s;
        }
        input[type="text"]:focus { border-color: #6366f1; }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            cursor: pointer;
            font-weight: 600;
            transition: opacity .15s;
        }
        .btn:hover { opacity: .85; }
        .btn-primary { background: #6366f1; color: #fff; }
        .btn-danger  { background: #ef4444; color: #fff; padding: 6px 12px; font-size: .85rem; }
        .btn-edit    { background: #f59e0b; color: #fff; padding: 6px 12px; font-size: .85rem; }
        .error { color: #dc2626; font-size: .875rem; margin-top: 6px; }
        .todo-list { list-style: none; }
        .todo-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .todo-item:last-child { border-bottom: none; }
        .todo-checkbox { width: 20px; height: 20px; cursor: pointer; accent-color: #6366f1; }
        .todo-title {
            flex: 1;
            font-size: 1rem;
            color: #111827;
        }
        .todo-title.completed {
            text-decoration: line-through;
            color: #9ca3af;
        }
        .actions { display: flex; gap: 6px; }
        .edit-form { display: none; flex: 1; gap: 8px; }
        .edit-form input { flex: 1; }
        .stats {
            text-align: right;
            font-size: .875rem;
            color: #6b7280;
            margin-bottom: 8px;
        }
        .empty {
            text-align: center;
            color: #9ca3af;
            padding: 32px 0;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Todo リスト</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    {{-- 新規追加フォーム --}}
    <div class="card">
        <form action="{{ route('todos.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <input type="text" name="title" placeholder="新しいタスクを入力..." value="{{ old('title') }}" autofocus>
                <button type="submit" class="btn btn-primary">追加</button>
            </div>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </form>
    </div>

    {{-- Todo一覧 --}}
    <div class="card">
        @if(count($todos) > 0)
            <p class="stats">
                {{ count(array_filter($todos, fn($t) => $t->isCompleted())) }} / {{ count($todos) }} 完了
            </p>
            <ul class="todo-list">
                @foreach($todos as $todo)
                <li class="todo-item" id="item-{{ $todo->id()->value() }}">
                    {{-- 完了トグル --}}
                    <form action="{{ route('todos.toggle', $todo->id()->value()) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" style="background:none;border:none;cursor:pointer;padding:0;">
                            <input type="checkbox" class="todo-checkbox"
                                {{ $todo->isCompleted() ? 'checked' : '' }}
                                onclick="this.closest('form').submit()">
                        </button>
                    </form>

                    {{-- タイトル表示 --}}
                    <span class="todo-title {{ $todo->isCompleted() ? 'completed' : '' }}"
                          id="title-{{ $todo->id()->value() }}">
                        {{ $todo->title()->value() }}
                    </span>

                    {{-- 編集フォーム (非表示) --}}
                    <form class="edit-form" id="edit-form-{{ $todo->id()->value() }}"
                          action="{{ route('todos.update', $todo->id()->value()) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="text" name="title" value="{{ $todo->title()->value() }}">
                        <button type="submit" class="btn btn-primary">保存</button>
                        <button type="button" class="btn btn-edit"
                                onclick="toggleEdit({{ $todo->id()->value() }})">キャンセル</button>
                    </form>

                    <div class="actions" id="actions-{{ $todo->id()->value() }}">
                        <button class="btn btn-edit"
                                onclick="toggleEdit({{ $todo->id()->value() }})">編集</button>
                        <form action="{{ route('todos.destroy', $todo->id()->value()) }}" method="POST"
                              onsubmit="return confirm('削除しますか？')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">削除</button>
                        </form>
                    </div>
                </li>
                @endforeach
            </ul>
        @else
            <p class="empty">タスクがありません。最初のタスクを追加してください。</p>
        @endif
    </div>
</div>

<script>
function toggleEdit(id) {
    const title = document.getElementById('title-' + id);
    const editForm = document.getElementById('edit-form-' + id);
    const actions = document.getElementById('actions-' + id);

    if (editForm.style.display === 'flex') {
        editForm.style.display = 'none';
        title.style.display = '';
        actions.style.display = 'flex';
    } else {
        editForm.style.display = 'flex';
        title.style.display = 'none';
        actions.style.display = 'none';
        editForm.querySelector('input').focus();
    }
}
</script>
</body>
</html>
