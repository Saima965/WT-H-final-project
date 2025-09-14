<?php
session_start(); 
require 'config.php'; 


/
if(!isset($_SESSION['user']) || $_SESSION['role']!=='admin'){ 
    header("Location:index.php");
    exit; 
}



if(isset($_GET['del_comment'])){
    $id = intval($_GET['del_comment']); 
    mysqli_query($conn, "DELETE FROM comments WHERE id=$id"); 
}


$search_keyword = ''; 
if(isset($_GET['keyword']) && !empty(trim($_GET['keyword']))){
    
    $search_keyword = mysqli_real_escape_string($conn, trim($_GET['keyword']));

  
    $comments = mysqli_query($conn, "SELECT * FROM comments WHERE username LIKE '%$search_keyword%' ORDER BY id DESC");
} else {
    
    $comments = mysqli_query($conn, "SELECT * FROM comments ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin - Comments</title>
    <!-- Link to external CSS for comments table styling -->
    <link rel="stylesheet" type="text/css" href="css/admin_reviews.css">
</head>
<body>

<?php include 'ad_header.php'; ?> 

<div class="container">
    <h2>Admin Panel - Manage Comments</h2>

    
    <h3>Comments</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Movie ID</th>
            <th>Customer</th>
            <th>Comment</th>
            <th>Action</th>
        </tr>

        
        <?php if($search_keyword != ''): ?>
        <tr>
            <td colspan="5" style="text-align:center; font-weight:bold; background-color:#f0f0f0;">
                Showing results for: "<?php echo htmlspecialchars($search_keyword); ?>"
            </td>
        </tr>
        <?php endif; ?>

      
        <?php if(mysqli_num_rows($comments) == 0): ?>
        <tr>
            <td colspan="5" style="text-align:center;">No comments found.</td>
        </tr>
        <?php else: ?>
           
            <?php while($c = mysqli_fetch_assoc($comments)){ ?>
            <tr>
                <td><?php echo $c['id']; ?></td> 
                <td><?php echo $c['movie_id']; ?></td> 
                <td><?php echo htmlspecialchars($c['username']); ?></td> 
                <td><?php echo htmlspecialchars($c['comment']); ?></td> 
                
                <td>
                    <a href="?del_comment=<?php echo $c['id']; ?>" onclick="return confirm('Delete this comment?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        <?php endif; ?>
    </table>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
