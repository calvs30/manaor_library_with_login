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
	<title>Delete Borrower</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<h1>Are you sure you want to delete this borrower?</h1>
	<?php $getBorrowerByID = getBorrowerByID($pdo, $_GET['borrower_id']); ?>
	<div class="container" style="border: 2px solid #e74c3c; padding: 20px;">
		<h2>Name: <?php echo $getBorrowerByID['first_name'] . " " . $getBorrowerByID['last_name']; ?></h2>
		<h2>Address: <?php echo $getBorrowerByID['home_address']; ?></h2>
		<h2>Contact: <?php echo $getBorrowerByID['contact_number']; ?></h2>

		<div class="editAndDelete" style="margin-top: 20px;">
			<form action="core/handleForms.php?borrower_id=<?php echo $_GET['borrower_id']; ?>" method="POST">
				<input type="submit" name="deleteBorrowerBtn" value="Confirm Delete" style="background-color: #e74c3c;">
				<a href="index.php" style="background-color: #7f8c8d; padding: 10px; color: white; border-radius: 4px; text-decoration: none;">Cancel</a>
			</form>			
		</div>	
	</div>
</body>
</html>