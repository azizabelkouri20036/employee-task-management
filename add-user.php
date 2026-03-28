<?php
session_start();

if (isset($_SESSION['role']) && isset($_SESSION['id'])) {
    
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"> 
    <link rel="stylesheet" href="/task_management_systeme/css/style.css?v=1">
</head>
<body>

<input type="checkbox" id="checkbox">
<?php include "inc/header.php" ?>
<div class="body">
	<?php include "inc/nav.php" ?>
	

	<section class="section-1">
       <h4 class="title"> Add Users <a href="user.php"> Users</a></h4>
       <div>
       <form class="form-1" method="POST" action="app/add-user.php">

    <?php if (isset($_GET['error'])): ?>
        <div class="danger">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="success">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <!-- ✅ FORM FIELDS (ALWAYS VISIBLE) -->
    <div class="input-holder">
        <label>Full Name</label>
        <input type="text" name="full_name" class="input-1" placeholder="Full Name">
    </div>

    <div class="input-holder">
        <label>Username</label>
        <input type="text" name="user_name" class="input-1" placeholder="Username">
    </div>

    <div class="input-holder">
        <label>Password</label>
        <input type="password" name="password" class="input-1" placeholder="Password">
    </div>

    <button class="submit-btn">Add</button>
     </form>
    </div>
     
       
      
	</section>
</div>
<script type ="text/javascript"> 
var active = document.querySelector("#navList li:nth-child(2)");
    active.classList.add("active");
</script>

</body>
</html>

<?php
} else {
    $em = "First login";
    header("Location: login.php?error=" . urlencode($em));
    exit();
}