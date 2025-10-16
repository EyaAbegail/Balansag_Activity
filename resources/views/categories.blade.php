<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
</head>
<body>
    <h1>Categories</h1>
    @foreach($categories as $category)
        <h3>{{ $category->name }}</h3>
        <ul>
            @foreach($category->books as $book)
                <li>{{ $book->title }}</li>
            @endforeach
        </ul>
    @endforeach
</body>
</html>
