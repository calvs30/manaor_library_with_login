<?php  
require_once 'dbConfig.php';

function insertNewUser($pdo, $username, $password) {
    $checkUserSql = "SELECT * FROM user_passwords WHERE username = ?";
    $stmt = $pdo->prepare($checkUserSql);
    $stmt->execute([$username]);
    if ($stmt->rowCount() == 0) {
        $sql = "INSERT INTO user_passwords (username,password) VALUES(?,?)";
        return $pdo->prepare($sql)->execute([$username, $password]);
    }
    return false;
}

function loginUser($pdo, $username, $password) {
    $sql = "SELECT * FROM user_passwords WHERE username=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]); 
    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch();
        if ($password == $user['password']) {
            $_SESSION['username'] = $user['username'];
            return true;
        }
    }
    return false;
}

function insertBorrower($pdo, $f_name, $l_name, $address, $contact, $added_by) {
    $sql = "INSERT INTO borrowers (first_name, last_name, home_address, contact_number, added_by) VALUES(?,?,?,?,?)";
    return $pdo->prepare($sql)->execute([$f_name, $l_name, $address, $contact, $added_by]);
}

function updateBorrower($pdo, $f_name, $l_name, $address, $contact, $added_by, $id) {
    $sql = "UPDATE borrowers SET first_name = ?, last_name = ?, home_address = ?, contact_number = ?, added_by = ? WHERE borrower_id = ?";
    return $pdo->prepare($sql)->execute([$f_name, $l_name, $address, $contact, $added_by, $id]);
}

function getAllBorrowers($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM borrowers");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getBorrowerByID($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM borrowers WHERE borrower_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function deleteBorrower($pdo, $id) {
    $pdo->prepare("DELETE FROM books WHERE borrower_id = ?")->execute([$id]);
    return $pdo->prepare("DELETE FROM borrowers WHERE borrower_id = ?")->execute([$id]);
}

function insertBook($pdo, $title, $cat, $b_id) {
    $sql = "INSERT INTO books (book_title, book_category, borrower_id) VALUES (?,?,?)";
    return $pdo->prepare($sql)->execute([$title, $cat, $b_id]);
}

function getBooksByBorrower($pdo, $b_id) {
    $sql = "SELECT * FROM books WHERE borrower_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$b_id]);
    return $stmt->fetchAll();
}

function getBookByID($pdo, $id) {
    $sql = "SELECT books.*, CONCAT(borrowers.first_name,' ',borrowers.last_name) AS borrower_name 
            FROM books JOIN borrowers ON books.borrower_id = borrowers.borrower_id WHERE book_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function updateBook($pdo, $title, $cat, $id) {
    $sql = "UPDATE books SET book_title = ?, book_category = ? WHERE book_id = ?";
    return $pdo->prepare($sql)->execute([$title, $cat, $id]);
}

function deleteBook($pdo, $id) {
    return $pdo->prepare("DELETE FROM books WHERE book_id = ?")->execute([$id]);
}
?>