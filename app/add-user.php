<?php
session_start();

if (
    isset($_POST['user_name']) &&
    isset($_POST['password']) &&
    isset($_POST['full_name']) &&
    $_SESSION['role'] !== 'admin')
{

    include "../../DB_connection.php";

    function validate_input($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    $user_name = validate_input($_POST['user_name']);
    $password  = validate_input($_POST['password']);
    $full_name = validate_input($_POST['full_name']);

    // Check empty fields
    if (empty($user_name)) {
        header("Location: ../add-user.php?error=User name is required");
        exit();
    }

    if (empty($password)) {
        header("Location: ../add-user.php?error=Password is required");
        exit();
    }

    if (empty($full_name)) {
        header("Location: ../add-user.php?error=Full name is required");
        exit();
    }

    // Hash password 🔐
    $password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    include "user.php";

    $data = array($full_name, $user_name, $password, "employee");
    insert_user($conn, $data);
    

    header("Location: ../add-user.php?success=Account created");
    exit();

} else {
    header("Location: ../add-user.php?error=All fields required");
    exit();
}