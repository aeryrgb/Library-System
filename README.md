# myLib - Library Management System

## Description / Overview
**myLib** is a simple and intuitive Library Management System designed to help users manage book inventories efficiently. Developed as part of the midterm examination, this system allows users to add, view, edit, and delete book records through a clean and user-friendly interface.

## Objectives
- Understand the fundamentals of CRUD operations in web development.
- Learn how to design and implement a functional user interface.
- Apply object-oriented programming and database integration.
- Develop a practical system that simulates real-world library management.

## Features / Functionality
- Add New Book: Easily input new book details into the system.
- View Book Details: Access full information about each book.
- Edit Book: Update book information as needed.
- Delete Book: Remove books from the inventory.
- Categorization: Organize books by category (e.g., History, Fiction).
- Search & Filter (optional enhancement): Quickly find books by title or author.

## Installation Instructions
1. *Clone the repository:*
git clone git clone <repo-url>
cd myLib
2. *Install Dependencies*
composer install 
npm install
3. *Environment setup:*
- Copy .env.example to .env and configure database credentials. 
- Generate application key:
4. *Database setup:*
php artisan migrate –seed
5. *Run the application:*
php artisan serve 
npm run dev

## Usage
-	Launch the application.
-	Click on the "+ Add New Book" button to input a new book.
-	Use the View, Edit, or Delete buttons to manage existing books.
-	Books are displayed as cards with relevant details including title, author, ISBN, publisher, year, category, and status.

## Code Snippets
### List All Books
public function index()
{
    $books = Book::paginate(10);
    return view('librarian.bookManagement', compact('books'));
}

	
### Create/Save Book

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'isbn' => 'required|string|max:255|unique:books',
        'category' => 'nullable|string|max:255',
        'quantity_total' => 'required|integer|min:0',
    ]);

    Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'isbn' => $request->isbn,
        'category' => $request->category,
        'quantity_total' => $request->quantity_total,
        'quantity_available' => $request->quantity_total,
    ]);

    return redirect()->route('books.index')->with('success', 'Book added successfully.');
}

### Edit/Update Book

public function update(Request $request, $book_id)
{
    $book = Book::findOrFail($book_id);

    $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'isbn' => 'required|string|max:255|unique:books,isbn,' . $book->book_id . ',book_id',
        'category' => 'nullable|string|max:255',
        'quantity_total' => 'required|integer|min:0',
    ]);

    $diff = $request->quantity_total - $book->quantity_total;
    $book->quantity_total = $request->quantity_total;
    $book->quantity_available += $diff;

    $book->title = $request->title;
    $book->author = $request->author;
    $book->isbn = $request->isbn;
    $book->category = $request->category;
    $book->save();

    return redirect()->route('books.index')->with('success', 'Book updated successfully.');
}



### Delete

public function destroy($book_id)
{
    $book = Book::findOrFail($book_id);
    $book->delete();
    return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
}

## Folder Structure

- app/Models: Eloquent models (User, Book, Transaction, Role, Fine)
- app/Http/Controllers: Controllers for authentication, user, book, and transaction management
- resources/views: Blade templates for UI
- routes/web.php: Route definitions
- database/migrations: Database schema
- database/seeders: Initial data (roles, etc.)

## Database Schema

- *roles*: role_id, name
- *users*: user_id, username, fname, mi, lname, email, password, role_id
- *books*: book_id, title, author, isbn, category, quantity_total, quantity_available
- *transactions*: transaction_id, user_id, book_id, borrow_date, due_date, return_date, status, quantity
- *fines*: fine_id, transaction_id, amount, paid, date_paid

## Contributors

- *Aeriel T. Rivera.*

- Developed for DMMMSU System Integration and Architecture 2 (AY 2025-26).
