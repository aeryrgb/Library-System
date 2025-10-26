<?php
session_start();

// Logout functionality
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}

// Access control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: login.php');
    exit();
}

// Add new book functionality
if (isset($_POST['add_book'])) {
    $title = trim($_POST['book_title']);
    $author = trim($_POST['author']);
    if ($title && $author) {
        if (!isset($_SESSION['books'])) {
            $_SESSION['books'] = [];
        }
        $_SESSION['books'][] = [
            'title' => $title,
            'author' => $author,
            'borrower' => 'Student ' . rand(1, 5)
        ];
    }
}

// Prepare borrowers list
$borrowers = [];
if (isset($_SESSION['books'])) {
    foreach ($_SESSION['books'] as $book) {
        $borrowers[] = [
            'name' => $book['borrower'],
            'book' => $book['title']
        ];
    }
} else {
    $borrowers = [
        ['name' => 'Alice', 'book' => 'Math 101'],
        ['name' => 'Bob', 'book' => 'Physics Fundamentals'],
        ['name' => 'Charlie', 'book' => 'Chemistry Basics']
    ];
}

echo "Welcome, User!";
?>
<div style="display:flex; margin-top:20px;">
    <!-- Sidebar: List of students who borrowed books -->
    <div style="width:250px; margin-right:40px; border-right:1px solid #ccc; padding-right:20px;">
        <h3>Students Who Borrowed Books</h3>
        <ul>
            <?php
            foreach ($borrowers as $student) {
                echo "<li>{$student['name']} - <em>{$student['book']}</em></li>";
            }
            ?>
        </ul>
    </div>

    <!-- Main content: Add new book form and logout -->
    <div style="flex:1; padding-left:20px;">
        <label>Click below to log out:</label>
        <form method="post">
            <button type="submit" name="logout">Log Out</button>
        </form>
        <hr>
        <h3>Add New Book</h3>
        <form method="post">
            <input type="text" placeholder="Book Title" name="book_title" required>
            <input type="text" placeholder="Author" name="author" required>
            <button type="submit" name="add_book">Add Book</button>
        </form>
    </div>
</div>
</div>
</div>
