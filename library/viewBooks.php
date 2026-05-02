<?php 
require_once 'core/dbConfig.php'; 
require_once 'core/functions.php'; 
if (!isset($_SESSION['username'])) { 
    header("Location: login.php"); 
    exit(); 
    }
?>
<!DOCTYPE html>
<html>
<head><title>Borrowed Books</title><link rel="stylesheet" href="styles.css"></head>
<body>
    <a href="index.php" class="back-link">← Back</a>
    <?php $b = getBorrowerByID($pdo, $_GET['borrower_id']); ?>
    <h1>Books for: <?php echo $b['first_name'] . " " . $b['last_name']; ?></h1>

    <form action="core/handleForms.php?borrower_id=<?php echo $_GET['borrower_id']; ?>" method="POST">
        <p><label>Title</label><input type="text" name="bookTitle" required></p>
        <p><label>Category</label><input type="text" name="bookCategory" required></p>
        <input type="submit" name="insertNewBookBtn" value="Add Book">
    </form>

    <table>
        <tr><th>Title</th><th>Category</th><th>Date Borrowed</th><th>Actions</th></tr>
        <?php $books = getBooksByBorrower($pdo, $_GET['borrower_id']); foreach ($books as $row) { ?>
        <tr>
            <td><?php echo $row['book_title']; ?></td>
            <td><?php echo $row['book_category']; ?></td>
            <td><?php echo $row['date_borrowed']; ?></td>
            <td>
                <a href="editBook.php?book_id=<?php echo $row['book_id']; ?>&borrower_id=<?php echo $_GET['borrower_id']; ?>" class="edit-btn">Edit</a>
                <a href="deleteBook.php?book_id=<?php echo $row['book_id']; ?>&borrower_id=<?php echo $_GET['borrower_id']; ?>" class="delete-btn">Return</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>