<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
</head>
<body>
    <h1>Books</h1>
    <ul>
    @foreach($books as $book)
        <li>
            <strong>{{ $book->title }}</strong> by {{ $book->author->name }} (Category: {{ $book->category->name }})
        </li>
    @endforeach
    </ul>
</body>
</html>
