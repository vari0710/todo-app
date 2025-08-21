<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">

    <title>Todo List</title>
</head>

<body>
        <h1 style="font-size: 60px; display: flex; justify-content: center; align-items: center; margin-top: 30px; margin-bottom: 50px">
            <span style="cont-size: 700px; font-weight: bold; color: #3B82F6">Todo </span> List
        </h1>
        <ul style="display: flex; flex-direction: column; align-items: center; padding: 0;">
            @foreach($tasks as $task)
                <span style="margin: 20px 10px">
                    作成日：{{ $task->created_at->format('Y年m月d日') }}
                </span>

                <li style="display: flex; align-items: center; width: 600px; justify-content: center; margin-bottom: 20px; list-style: none;">
                    <form action="{{ route('tasks.updateCompletion', $task->id) }}" method="post" style="display: flex; align-items: center;">
                        @csrf
                        @method('PATCH')
                        <input type="checkbox" name="conpleted" {{ $task->conpleted ? 'checked' : '' }} onchange="this.form.submit()">
                        <span style="margin: 0 10px; font-size: 25px; {{ $task->conpleted ? 'text-decoration: line-through;' : '' }}">
                            {{ $task->title }}
                        </span>
                    </form>

                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary" style="font-size: 20px; margin: 0 10px">
                        編集
                    </a>

                    <form action="{{ route('tasks.destroy', $task) }}" method="post" style="margin-left: 10px;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-dark" type="submit" style="font-size: 20px;">削除</button>
                    </form> 
                </li>
            @endforeach
        </ul>

        @if($tasks->isEmpty())
           <p>タスクがありません。</p>
        @endif

    <script src="/js/app.js"></script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
</body>
</html>
