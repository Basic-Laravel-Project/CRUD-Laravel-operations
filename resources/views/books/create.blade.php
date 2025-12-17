<h1>Add Book</h1>

<form action="{{ route('books.store') }}" method="POST">
    @csrf

    Title: <input type="text" name="title"><br><br>
    Author: <input type="text" name="author"><br><br>
    Published Date: <input type="date" name="published_date"><br><br>
    Genre: <input type="text" name="genre"><br><br>

    <button type="submit">Save</button>
</form>
