<h1>Edit Book</h1>

<form action="{{ route('books.update', $book->id) }}" method="POST">
    @csrf
    @method('PUT')

    Title: <input type="text" name="title" value="{{ $book->title }}"><br><br>
    Author: <input type="text" name="author" value="{{ $book->author }}"><br><br>
    Published Date: <input type="date" name="published_date" value="{{ $book->published_date }}"><br><br>
    Genre: <input type="text" name="genre" value="{{ $book->genre }}"><br><br>

    <button type="submit">Update</button>
</form>
