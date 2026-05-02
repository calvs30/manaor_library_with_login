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
<head><title>Library Home</title><link rel="stylesheet" href="styles.css"></head>
<body>
    <div style="text-align: right;">
        <p class="admin-name">Admin: <?php echo $_SESSION['username']; ?> | <a href="core/handleForms.php?logoutAUser=1" class="logout-btn">Logout</a></p>
    </div>
    <h1>Library Borrowing System</h1>
    
    <form action="core/handleForms.php" method="POST">
        <h2>Register New Borrower</h2>
        <p><label>First Name</label><input type="text" name="firstName" required></p>
        <p><label>Last Name</label><input type="text" name="lastName" required></p>
        <p><label>Address</label><input type="text" name="homeAddress" required></p>
        <p><label>Contact</label><input type="text" name="contactNumber" required></p>
        <input type="submit" name="insertBorrowerBtn" value="Register">
    </form>

    <table>
        <tr>
            <th>Name</th>
            <th>Contact</th>
            <th>Added/Updated By</th>
            <th>Last Updated</th>
            <th>Actions</th>
        </tr>
        <?php $borrowers = getAllBorrowers($pdo); foreach ($borrowers as $row) { ?>
        <tr>
            <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
            <td><?php echo $row['contact_number']; ?></td>
            <td style="color:blue; font-weight:bold;"><?php echo $row['added_by']; ?></td>
            <td><?php echo $row['last_updated']; ?></td>
            <td>
                <a href="viewBooks.php?borrower_id=<?php echo $row['borrower_id']; ?>" class="view-btn">Books</a>
                <a href="editBorrower.php?borrower_id=<?php echo $row['borrower_id']; ?>" class="edit-btn">Edit</a>
                <a href="deleteBorrower.php?borrower_id=<?php echo $row['borrower_id']; ?>" class="delete-btn">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>