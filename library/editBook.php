<?php 
require_once 'core/dbConfig.php'; 
require_once 'core/functions.php'; 
if (!isset($_SESSION['username'])) { 
	header("Location: login.php"); 
	exit(); 
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Edit Book</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<a href="viewBooks.php?borrower_id=<?php echo $_GET['borrower_id']; ?>" class="back-link">← Return to Book List</a>
	<h1>Edit Borrowed Book</h1>
	<?php $getBookByID = getBookByID($pdo, $_GET['book_id']); ?>
	<form action="core/handleForms.php?book_id=<?php echo $_GET['book_id']; ?>&borrower_id=<?php echo $_GET['borrower_id']; ?>" method="POST">
		<p>
			<label for="bookTitle">Book Title</label> 
			<input type="text" name="bookTitle" value="<?php echo $getBookByID['book_title']; ?>">
		</p>
		<p>
			<label for="bookCategory">Category</label> 
			<input type="text" name="bookCategory" value="<?php echo $getBookByID['book_category']; ?>">
		</p>
		<input type="submit" name="editBookBtn" value="Update Book">
	</form>
</body>
</html>