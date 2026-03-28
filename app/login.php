<?php
session_start();

if (isset($_POST['user_name']) && isset($_POST['password'])) {

include "../../DB_connection.php";
    function validate_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $user_name = validate_input($_POST['user_name']);
    $password  = validate_input($_POST['password']);

    // Check empty fields
    if (empty($user_name)) {
        $em = "User name is required";
        header("Location: ../login.php?error=$em");
        exit();
    } else if (empty($password)) {
        $em = "Password is required";
        header("Location: ../login.php?error=$em");
        exit();
    }

    // Prepare query
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $user_name);
    $stmt->execute();

    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        $user_nameDb = $user['username'];
        $passwordDb  = $user['password'];
        $role        = $user['role'];
        $id          = $user['id'];

        // Verify password
        if (password_verify($password, $passwordDb)) {

            $_SESSION['role'] = $role;
            $_SESSION['id'] = $id;
            $_SESSION['username'] = $user_nameDb;

            header("Location: ../index.php");
            exit();

        } else {
            $em = "Incorrect username or password";
            header("Location: ../login.php?error=$em");
            exit();
        }

    } else {
        $em = "Incorrect username or password";
        header("Location: ../login.php?error=$em");
        exit();
    }

} else {
    $em = "Unknown error occurred";
    header("Location: ../login.php?error=$em");
    exit();
}
?>