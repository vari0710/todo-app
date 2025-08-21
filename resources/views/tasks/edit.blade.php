<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">
    <title>タスク編集</title>
</head>
<body>
        <h1 style="font-size: 60px; display: flex; justify-content: center; align-items: center; margin-top: 30px; margin-bottom: 50px">
            <span style="cont-size: 700px; font-weight: bold; color: #3B82F6">タスク</span>編集
        </h1>
        @if ($errors->any())
        <div class="alert alert-denger">
            <ul>
                @foreach($errors->all() as $error)
                <li>
                    {{$error}}
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{route('tasks.update', $task)}}" method="POST">
            @csrf
            @method('PUT')
            <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 20px; list-style: none;">
                <label for="title" style="margin: 5px 10px">
                    編集:
                </label>
                <input type="text" id="title" name="title" value='{{$task->title}}'>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px">更新</button>
            </div>

    <script src="/js/app.js"></script>
    
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>

</body>
</html>