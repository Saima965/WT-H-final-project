<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Movie Info Website</title>

  
  <link rel="stylesheet" href="css/ad_header.css">

 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<header class="header">
  
  <a href="#" class="logo">
    <i class="fa-solid fa-tv" style="color: #ffffff;"></i> CineScope
  </a>
  
  
  <nav class="navbar">
     <a href="editor_dashboard.php">All Movies</a>
    <a href="editor_add_pending_movies.php">Add & Pending Movies</a>
     <a href="editor_ratings_overview.php">Ratings Overview</a>
    <a href="editor_watchlist_stats.php">Watchlist Stats</a>
    <a href="editor_notification.php">Notifications</a>
  </nav>
  
  <div class="icons">
    
    <span class="welcome-msg">Welcome, 
      <?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : 'editor'; ?>
    </span>

   
    <div class="fa fa-search" id="search-btn"></div>
   
    
    <div id="login-btn">
      <?php
     
      $defaultProfile = 'images/profile.png';
      $uploadDir = 'uploads/profile_images/';
      $profileImage = $defaultProfile;

      
      if(isset($_SESSION['user'])){
          $editorUser = $_SESSION['user'];
          $query = mysqli_query($conn, "SELECT profileimage FROM users WHERE username='$editorUser'");
          $row = mysqli_fetch_assoc($query);

          if(!empty($row['profileimage']) && file_exists($uploadDir . $row['profileimage'])){
              $profileImage = $uploadDir . $row['profileimage'];
          }
      }
      ?>
      <img src="<?php echo $profileImage; ?>" alt="Profile" 
           style="width:35px;height:35px;border-radius:50%;object-fit:cover;cursor:pointer;">
    </div>
  </div>
  
  
  <form class="search-form" method="GET" action="">
    
    <input type="text" id="search-box" name="keyword" placeholder="Search Here...." required>
    
    
    <input type="hidden" name="context" value="<?php echo isset($search_context) ? $search_context : ''; ?>">
    
    
    <label for="search-box" class="fa fa-search" onclick="this.closest('form').submit()"></label>
  </form> 
   
 
  <form action="#" class="profile">
    <a href="editor_profile.php" class="box">Profile</a><br>
    <a href="logout.php" class="box" style="color:#fff;">Logout</a>
  </form>
</header>


<script src="js/ad_header.js"></script>
