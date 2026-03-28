<?php
session_start();

if (!isset($_SESSION['role']) || !isset($_SESSION['id'])) {
    $em = "First login";
    header("Location: login.php?error=" . urlencode($em));
    exit();
}

include "DB_connection.php";
include "app/model/user.php";

// Check for user ID in GET
if (!isset($_GET['id'])) {
    header("Location: user.php");
    exit();
}

$id = $_GET['id'];
$user = get_user_by_id($conn, $id);

// Redirect if user not found
if (!$user) {
    header("Location: user.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"> 
    <link rel="stylesheet" href="/task_management_systeme/css/style.css?v=1">
</head>
<body>

<input type="checkbox" id="checkbox">
<?php include "inc/header.php" ?>
<div class="body">
    <?php include "inc/nav.php" ?>

    <section class="section-1">
        <h4 class="title"> Edit Users <a href="user.php"> Users</a></h4>
        <div>
            <form class="form-1" method="POST" action="/task_management_systeme/app/model/update-user.php">

                <!-- Display error -->
                <?php if (isset($_GET['error'])): ?>
                    <div class="danger"><?= htmlspecialchars($_GET['error']) ?></div>
                <?php endif; ?>

                <!-- Display success -->
                <?php if (isset($_GET['success'])): ?>
                    <div class="success"><?= htmlspecialchars($_GET['success']) ?></div>
                <?php endif; ?>

                <!-- Form fields -->
                <div class="input-holder">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" class="input-1" placeholder="Full Name" required>
                </div>

                <div class="input-holder">
                    <label>Username</label>
                    <input type="text" name="user_name" value="<?= htmlspecialchars($user['username']) ?>" class="input-1" placeholder="Username" required>
                </div>

                <div class="input-holder">
                    <label>Password</label>
                    <input type="password" name="password" class="input-1" placeholder="Enter new password" required>
                </div>

                <!-- Hidden ID field -->
                <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

                <!-- Submit button -->
                <button type="submit" class="submit-btn">Update</button>
            </form>
        </div>
    </section>
</div>

<script>
    // Highlight active nav item
    var active = document.querySelector("#navList li:nth-child(2)");
    if (active) active.classList.add("active");

    // Hide messages after 3 seconds
    setTimeout(() => {
        let msg = document.querySelector(".success, .danger");
        if (msg) msg.style.display = "none";
    }, 3000);
</script>

</body>
</html>