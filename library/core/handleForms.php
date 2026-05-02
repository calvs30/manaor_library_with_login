<?php  
require_once 'functions.php';
require_once 'dbConfig.php';

if (isset($_POST['registerUserBtn'])) {
    if (insertNewUser($pdo, $_POST['username'], sha1($_POST['password']))) {
        header("Location: ../login.php");
    }
}

if (isset($_POST['loginUserBtn'])) {
    if (loginUser($pdo, $_POST['username'], sha1($_POST['password']))) {
        header("Location: ../index.php");
    } else {
        $_SESSION['message'] = "Invalid credentials";
        header("Location: ../login.php");
    }
}

if (isset($_GET['logoutAUser'])) {
    unset($_SESSION['username']);
    header('Location: ../login.php');
}

if (isset($_POST['insertBorrowerBtn'])) {
    if (insertBorrower($pdo, $_POST['firstName'], $_POST['lastName'], $_POST['homeAddress'], $_POST['contactNumber'], $_SESSION['username'])) {
        header("Location: ../index.php");
    }
}

if (isset($_POST['editBorrowerBtn'])) {
    if (updateBorrower($pdo, $_POST['firstName'], $_POST['lastName'], $_POST['homeAddress'], $_POST['contactNumber'], $_SESSION['username'], $_GET['borrower_id'])) {
        header("Location: ../index.php");
    }
}

if (isset($_POST['deleteBorrowerBtn'])) {
    if (deleteBorrower($pdo, $_GET['borrower_id'])) {
        header("Location: ../index.php");
    }
}

if (isset($_POST['insertNewBookBtn'])) {
    if (insertBook($pdo, $_POST['bookTitle'], $_POST['bookCategory'], $_GET['borrower_id'])) {
        header("Location: ../viewBooks.php?borrower_id=" . $_GET['borrower_id']);
    }
}

if (isset($_POST['editBookBtn'])) {
    if (updateBook($pdo, $_POST['bookTitle'], $_POST['bookCategory'], $_GET['book_id'])) {
        header("Location: ../viewBooks.php?borrower_id=" . $_GET['borrower_id']);
    }
}

if (isset($_POST['deleteBookBtn'])) {
    if (deleteBook($pdo, $_GET['book_id'])) {
        header("Location: ../viewBooks.php?borrower_id=" . $_GET['borrower_id']);
    }
}
?>