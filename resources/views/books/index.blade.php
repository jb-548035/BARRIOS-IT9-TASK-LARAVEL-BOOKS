<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Books</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
<div class="container">
  <h1>Books</h1>
  <form action="/books123" method="POST" class="product-form">
    @csrf
    <div class="form-group">
      <label for="book_name123">Name:</label>
      <input type="text" id="book_name" name="book_name123">
    </div>

    <div class="form-group">
      <label for="book_author123">Author:</label>
      <input type="text" id="book_author" name="book_author123">
    </div>    

    <div class="form-group">
      <label for="book_stock123">Stock:</label>
      <input type="number" id="book_stock" name="book_stock123">
    </div>  
    
    <div class="form-group">
      <label for="book_date123">Date:</label>
      <input type="date" id="book_date" name="book_date123">
    </div>     

    <button type="submit" class="btn-submit">Save</button>
  </form>
  <hr>
  <table class="book-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Author</th>
        <th>Stock</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
      @foreach($items as $item)
      <tr>
        <td>{{ $item->id }}</td>
        <td>{{ $item->book_name }}</td>
        <td>{{ $item->book_author }}</td>
        <td>{{ $item->book_stock }}</td>
        <td>{{ $item->book_date }}</td>
        <td>
          <a href="/books/{{ $item->id }}/edit">✏️</a>
          <form action="/books/{{ $item->id }}" method="post"
          style="display:inline;">
          @csrf
          @method('DELETE')
          <BUTTON type = "submit">🗑️</BUTTON>
        </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
</body>
</html>