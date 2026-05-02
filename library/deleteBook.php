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
<head><title>Return Book</title><link rel="stylesheet" href="styles.css"></head>
<body>
    <?php $book = getBookByID($pdo, $_GET['book_id']); ?>
    <h1>Confirm Book Return</h1>
    <div class="container" style="padding: 20px; border: 2px solid #3498db;">
        <h2>Title: <?php echo $book['book_title']; ?></h2>
        <p>Borrowed by: <?php echo $book['borrower_name']; ?></p>
        <form action="core/handleForms.php?book_id=<?php echo $_GET['book_id']; ?>&borrower_id=<?php echo $_GET['borrower_id']; ?>" method="POST">
            <input type="submit" name="deleteBookBtn" value="Confirm Return" style="background:#3498db;">
            <a href="viewBooks.php?borrower_id=<?php echo $_GET['borrower_id']; ?>">Cancel</a>
        </form>
    </div>
</body>
</html>