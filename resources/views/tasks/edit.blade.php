<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 40%;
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

        .back {
            display: block;
            margin-bottom: 20px;
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        button {
            margin-top: 20px;
            width: 100%;
            background: #27ae60;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1e8449;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Edit Task</h1>

    <a href="/tasks" class="back">← Back to Task List</a>

    <form action="/tasks/{{ $task->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Title *</label>
        <input type="text" name="title" value="{{ old('title', $task->title) }}">
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Description</label>
        <textarea name="description">{{ old('description', $task->description) }}</textarea>

        <label>Priority</label>
        <select name="priority">
            <option value="Low" {{ $task->priority == 'Low' ? 'selected' : '' }}>Low</option>
            <option value="Medium" {{ $task->priority == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="High" {{ $task->priority == 'High' ? 'selected' : '' }}>High</option>
        </select>

        <label>Status</label>
        <select name="status">
            <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed</option>
        </select>

        <button type="submit">Update Task</button>
    </form>

</div>

</body>
</html>
