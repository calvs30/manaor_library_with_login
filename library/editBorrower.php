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
<head><title>Edit Borrower</title><link rel="stylesheet" href="styles.css"></head>
<body>
    <a href="index.php" class="back-link">← Return</a>
    <?php $user = getBorrowerByID($pdo, $_GET['borrower_id']); ?>
    <form action="core/handleForms.php?borrower_id=<?php echo $_GET['borrower_id']; ?>" method="POST">
        <h1>Edit Borrower</h1>
        <p><label>First Name</label><input type="text" name="firstName" value="<?php echo $user['first_name']; ?>"></p>
        <p><label>Last Name</label><input type="text" name="lastName" value="<?php echo $user['last_name']; ?>"></p>
        <p><label>Address</label><input type="text" name="homeAddress" value="<?php echo $user['home_address']; ?>"></p>
        <p><label>Contact</label><input type="text" name="contactNumber" value="<?php echo $user['contact_number']; ?>"></p>
        <input type="submit" name="editBorrowerBtn" value="Update">
    </form>
</body>
</html>