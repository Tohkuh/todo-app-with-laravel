<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eaffd0 0%, #b6ff7e 100%);
            min-height: 100vh;
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .todo-container {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(102, 204, 0, 0.15);
            padding: 40px 32px;
            width: 100%;
            max-width: 420px;
            text-align: center;
        }
        h1 {
            color: #7ed957;
            font-size: 2.2rem;
            margin-bottom: 24px;
            font-weight: 700;
        }
        ul {
            list-style: none;
            padding: 0;
            margin: 0 0 24px 0;
        }
        li {
            background: #eaffd0;
            color: #333;
            margin-bottom: 12px;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(126, 217, 87, 0.08);
        }
        .add-todo-form {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
        }
        .add-todo-form input[type="text"] {
            flex: 1;
            padding: 10px 14px;
            border: 2px solid #7ed957;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
        }
        .add-todo-form button {
            background: #7ed957;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .add-todo-form button:hover {
            background: #5bbf3a;
        }
        .delete-btn {
            background: #ff6f61;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .delete-btn:hover {
            background: #e05547;
        }
    </style>
</head>
<body>
    <div class="todo-container">
        <h1>Trial Todo List</h1>
        <form class="add-todo-form" method="POST" action="{{ route('todos.store') }}">
            @csrf
            <input type="text" name="title" placeholder="Add a new task..." required>
            <button type="submit">Add</button>
        </form>


        <ul>
    @forelse($tasks as $task)
        <li>
            <span>{{ $task->title }}</span>
            <form method="POST" action="{{ route('todos.destroy', $task->id) }}" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn">Delete</button>
            </form>
        </li>
    @empty
        <li style="background: none; color: #aaa; box-shadow: none;">No todos yet!</li>
    @endforelse
        </ul>
    </div>
</body>
</html>