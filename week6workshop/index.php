
<div id="form_container">
    <form action='./add_book.php' method='post'>
        <label for="title">Title</label>
        <input type='text' name='title'><br>

        <label for="author">Author</label>
        <input type='text' name='author'><br>

        <label for="category">Category</label>
        <input type='text' name='category'><br>

        <label for="quantity">Quantity</label>
        <input type='number' name='quantity'><br>
        <button>Add Book</button>
            
    </form>
    
</div>
<div id="delete_container">
    <form action='./delete.php' method='get'>
        <label for="book_id">Book ID to Delete</label>
        <input type='number' name='book_id'><br>
        <button>Delete Book</button>
    </form>
</div>

<div id="book_search_container">
    <form action='./search_books.php' method='get'>
        <label for="search_term">Search Books</label>
        <input type='text' name='search_term'><br>
        <button>Search</button>
    </form>