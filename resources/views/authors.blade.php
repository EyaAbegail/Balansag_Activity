<!DOCTYPE html>
<html>
<head>
    <title>Authors</title>
</head>
<body>
    <h1>Authors</h1>
    @foreach($authors as $author)
        <h3>{{ $author->name }}</h3>
        <ul>
            @foreach($author->books as $book)
                <li>{{ $book->title }}</li>
            @endforeach
        </ul>
    @endforeach
</body>
</html>
