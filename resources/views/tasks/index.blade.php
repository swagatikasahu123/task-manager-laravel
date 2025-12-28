<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 70%;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #2c3e50;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        a.button {
            background: #3498db;
            color: #fff;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        a.button:hover {
            background: #2980b9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #2c3e50;
            color: #fff;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 12px;
            color: #fff;
            font-size: 12px;
        }

        .low { background: #27ae60; }
        .medium { background: #f39c12; }
        .high { background: #e74c3c; }

        .status {
            font-weight: bold;
            color: #555;
        }

        .actions a {
            margin-right: 8px;
            color: #3498db;
            text-decoration: none;
        }

        .actions button {
            background: none;
            border: none;
            color: #e74c3c;
            cursor: pointer;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Task Manager</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="top-bar">
        <div></div>
        <a href="/tasks/create" class="button">+ Add New Task</a>
    </div>

    <table>
        <tr>
            <th>Title</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        @forelse($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>

                <td>
                    <span class="badge {{ strtolower($task->priority) }}">
                        {{ $task->priority }}
                    </span>
                </td>

                <td class="status">{{ $task->status }}</td>

                <td class="actions">
                    <a href="/tasks/{{ $task->id }}/edit">Edit</a>

                    <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Delete this task?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="empty">No tasks found</td>
            </tr>
        @endforelse
    </table>

</div>

</body>
</html>
