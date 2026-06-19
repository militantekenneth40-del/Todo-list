<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TaskFlow Pro</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="app-wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4 class="logo">TaskFlow</h4>

        <div class="menu">
            <a href="#" class="active"><i class="bi bi-list-task"></i> My Tasks</a>
            <a href="#"><i class="bi bi-check2-circle"></i> Completed</a>
            <a href="#"><i class="bi bi-clock-history"></i> History</a>
        </div>

        <div class="footer">
            <small> Todo System</small>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <!-- TOP BAR -->
        <div class="topbar">
            <h3>My Tasks</h3>
            <span class="badge bg-primary">{{ count($tasks) }} Tasks</span>
        </div>

        <!-- ADD TASK -->
        <form method="POST" action="/task" class="task-input">
            @csrf
            <input type="text" name="title" placeholder="What do you need to do?" class="form-control">
            <button class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
            </button>
        </form>

        <!-- TASK LIST -->
        <div class="task-board">

            @foreach($tasks as $task)

            <div class="task-card {{ $task->is_done ? 'done' : '' }}">

                <div class="task-info">
                    <div class="task-title">{{ $task->title }}</div>

                    <div class="task-status">
                        @if($task->is_done)
                            <span class="status done-badge">Completed</span>
                        @else
                            <span class="status pending-badge">Pending</span>
                        @endif
                    </div>
                </div>

                <div class="task-actions">

                    <a href="/task/toggle/{{ $task->id }}" class="btn btn-success btn-sm">
                        <i class="bi bi-check-lg"></i>
                    </a>

                    <form action="/task/{{ $task->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>

</body>
</html>