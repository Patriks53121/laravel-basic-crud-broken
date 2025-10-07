<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
    @foreach($comments as $comment)
        <li>Id: {{$comment->id}}</li>
        <li>Comment: {{$comment->content}}</li>
        <form action="/comments/delete/{{$comment->id}} " method="POST">
            @csrf
            @method('Delete')
            <button type="submit">Delete</button>
        </form>
        <br />
    @endforeach
    </ul>

</body>
</html>
