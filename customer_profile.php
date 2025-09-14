<?php
session_start();
require 'config.php';

$msg = "";


if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'customer') {
    header("Location: index.php");
    exit;
}

$customer = $_SESSION['user'];


$uploadDir = 'uploads/profile_images/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);


$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE username='$customer'"));


if (isset($_POST['update_username'])) {
    $new_username = $_POST['new_username'];
    mysqli_query($conn, "UPDATE users SET username='$new_username' WHERE username='$customer'");
    $_SESSION['user'] = $new_username; 
    $customer = $new_username;
    $msg = "✅ Username updated!";
}


if (isset($_POST['update_password'])) {
    $new_pass = $_POST['new_password'];
    mysqli_query($conn, "UPDATE users SET password='$new_pass' WHERE username='$customer'");
    $msg = "✅ Password updated!";
}


if (isset($_POST['update_email'])) {
    $new_email = $_POST['new_email'];
    mysqli_query($conn, "UPDATE users SET email='$new_email' WHERE username='$customer'");
    $msg = "✅ Email updated!";
}


if (isset($_POST['upload_image']) && isset($_FILES['profile_image'])) {
    $file = $_FILES['profile_image'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $customer . '.' . $ext; 
    $target = $uploadDir . $filename;

    
    if (!empty($user['profileimage']) && $user['profileimage'] != '' && file_exists($uploadDir . $user['profileimage'])) {
        unlink($uploadDir . $user['profileimage']);
    }

    
    if (move_uploaded_file($file['tmp_name'], $target)) {
        mysqli_query($conn, "UPDATE users SET profileimage='$filename' WHERE username='$customer'");
        $msg = "✅ Profile image updated!";
        $user['profileimage'] = $filename; 
    } else {
        $msg = "❌ Failed to upload image!";
    }
}


if (isset($_POST['delete_account'])) {
    
    if (!empty($user['profileimage']) && file_exists($uploadDir . $user['profileimage'])) {
        unlink($uploadDir . $user['profileimage']);
    }

    mysqli_query($conn, "DELETE FROM users WHERE username='$customer'");
    session_destroy();
    header("Location: index.php");
    exit;
}


$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE username='$customer'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>customer Profile</title>
    
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>
<?php include 'cu_header.php'; ?> 
<div class="profile-container">
    <h2>customer Profile Information</h2>

   
    <div class="profile-image">
        <?php 
        
        $profilePath = 'images/profile.png';
        if (!empty($user['profileimage']) && file_exists($uploadDir . $user['profileimage'])) {
            $profilePath = $uploadDir . $user['profileimage'];
        }
        ?>
        <img src="<?php echo $profilePath; ?>" alt="Profile Image">
    </div>

   
    <p>Username: <?php echo htmlspecialchars($user['username']); ?></p>
    <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>

    
    <h3>Update Username</h3>
    <form method="POST">
        <input type="text" name="new_username" placeholder="New Username" required>
        <input type="submit" name="update_username" value="Update">
    </form>

   
    <h3>Update Password</h3>
    <form method="POST">
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="submit" name="update_password" value="Update">
    </form>

    
    <h3>Update Email</h3>
    <form method="POST">
        <input type="email" name="new_email" placeholder="New Email" required>
        <input type="submit" name="update_email" value="Update">
    </form>

   
    <h3>Upload Profile Image</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="profile_image" accept="image/*" required>
        <input type="submit" name="upload_image" value="Upload">
    </form>

   
    <h3>Delete Account</h3>
    <form method="POST" class="delete-account" onsubmit="return confirm('Are you sure you want to delete your customer account?');">
        <input type="submit" name="delete_account" value="Delete Account">
    </form>

    
    <p class="msg"><?php echo $msg; ?></p>
</div>

</body>
</html>