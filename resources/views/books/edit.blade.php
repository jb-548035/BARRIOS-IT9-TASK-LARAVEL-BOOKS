<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UM Library</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
    <h1>Edit Product</h1>
        <form action="/books/{{ $item->id }}" method="POST" class="book-form">
            @csrf
            @method('PUT')
            <div class="form-group">
                <LABEL>Book Name:</LABEL>
                <input type="text" name="book_name123" value="{{ $item->book_name }}">
            </div>

            <div class="form-group">
                <LABEL>Book Author:</LABEL>
                <input type="text" name="book_author123" value="{{ $item->book_author }}">
            </div>

            <div class="form-group">
                <LABEL>Book Stock:</LABEL>
                <input type="number" name="book_stock123" value="{{ $item->book_stock }}">
            </div>            

            <div class="form-group">
                <LABEL>Book Date:</LABEL>
                <input type="date" name="book_date123" value="{{ $item->book_date }}">
            </div>              

            <button type = "submit" class="btn-submit">Update</button>
        </form>

        <br>
        <a href="/books" class="btn-submit" style="font-display=">Back</a>
    </div>
    
</body>
</html>