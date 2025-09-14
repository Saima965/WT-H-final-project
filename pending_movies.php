<?php
session_start(); 
require 'config.php'; 


if(!isset($_SESSION['user']) || $_SESSION['role']!=='admin'){ 
    header("Location:index.php"); 
    exit; 
}


function esc($conn,$v){ 
    return mysqli_real_escape_string($conn,$v); 
}


if(isset($_GET['approve'])){
    $id = intval($_GET['approve']); 
    $res = mysqli_query($conn,"SELECT * FROM pending_movie WHERE id=$id"); 

    if($res && mysqli_num_rows($res)>0){ 
        $row = mysqli_fetch_assoc($res); 

        
        $title = esc($conn,$row['title']);
        $genre = esc($conn,$row['genre']);
        $desc  = esc($conn,$row['description']);
        $img   = !empty($row['image']) ? "'".esc($conn,$row['image'])."'" : "NULL"; 
        $added_by = esc($conn,$row['added_by']); 

        
        mysqli_query($conn,"INSERT INTO movie(title,genre,description,image,added_by)
                            VALUES('$title','$genre','$desc',$img,'$added_by')") or die(mysqli_error($conn));

        
        mysqli_query($conn,"DELETE FROM pending_movie WHERE id=$id");

        
        $msg = "Your movie \"$title\" has been approved by admin.";
        mysqli_query($conn,"INSERT INTO notification(editor,message) VALUES('$added_by','$msg')") or die(mysqli_error($conn));
    }
}


if(isset($_GET['reject'])){
    $id = intval($_GET['reject']); 
    $res = mysqli_query($conn,"SELECT * FROM pending_movie WHERE id=$id"); 

    if($res && mysqli_num_rows($res)>0){ 
        $row = mysqli_fetch_assoc($res);

        
        if(!empty($row['image']) && file_exists('uploads/'.$row['image'])){
            @unlink('uploads/'.$row['image']); 
        }

      
        mysqli_query($conn,"DELETE FROM pending_movie WHERE id=$id");

        
        $editorUser = esc($conn,$row['added_by']);
        $msg = "Your movie \"{$row['title']}\" has been rejected by admin.";
        mysqli_query($conn,"INSERT INTO notification(editor,message) VALUES('$editorUser','$msg')") or die(mysqli_error($conn));
    }
}


$pending = mysqli_query($conn,"SELECT * FROM pending_movie"); 

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pending Movies</title>
<link rel="stylesheet" href="css/admin_pending_movies.css"> 
</head>
<body>

<?php include 'ad_header.php'; ?> 


<div class="content-wrapper">

<h3>Pending Movies</h3> 

<table border="1"> 
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Genre</th>
    <th>Added By</th>
    <th>Actions</th>
</tr>

<?php while($p=mysqli_fetch_assoc($pending)){ ?> 
<tr>
    <td><?php echo $p['id'];?></td> <!-- Movie ID -->
    <td><?php echo htmlspecialchars($p['title']);?></td> 
    <td><?php echo htmlspecialchars($p['genre']);?></td> 
    <td><?php echo htmlspecialchars($p['added_by']);?></td> 
    <td>
        
        <a href="?approve=<?php echo $p['id'];?>" onclick="return confirm('Approve this movie?')">Approve</a> |
        <a href="?reject=<?php echo $p['id'];?>" onclick="return confirm('Reject this movie?')">Reject</a>
    </td>
</tr>
<?php } ?> 

</table>

</div> 

<?php include 'footer.php'; ?> 

</body>
</html>
