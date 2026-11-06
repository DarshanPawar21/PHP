<?php

$con = mysqli_connect("localhost", "root", "", "ecommerce") or die("connection failed !");

if (isset($_GET['action'])== 'delete') {
    $id = $_GET['student_id'];
    $que = "select * from student where id = '$id'";
    @$que1 = mysqli_query($con,$que) or die("query failed !");
    @$que3 = mysqli_fetch_array($que1);
    @$image = $que3['image'];
    @unlink("image/".$image);
    $que2 = "delete from student where id = '$id'";
    mysqli_query($con, $que2) or die("Query failed !");
}


$que = "select * from student";

$que1 = mysqli_query($con, $que) or die("query failed !");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>table views</title>
</head>

<body>
    <a href="form.php">Form link</a>
    <table border="1" width="1000">
        <tr>
            <td>ID</td>
            <td>Name</td>
            <td>Phone</td>
            <td>Gender</td>
            <td>Qualifiction</td>
            <td>City</td>
            <td colspan = '2'>Action</td>
            <td>Image</td>
        </tr>
        <?php while ($que2 = mysqli_fetch_array($que1)) { ?>
            <tr>
                <td><?php echo $que2['id'] ?></td>
                <td><?php echo $que2['name'] ?></td>
                <td><?php echo $que2['phone'] ?></td>
                <td><?php echo $que2['gender'] ?></td>
                <td><?php echo $que2['qualifaction'] ?></td>
                <td><?php echo $que2['city'] ?></td>
                <td><a href="view.php?action=delete&student_id=<?php echo $que2['id']; ?>">Delete</a></td>
                <td><a href="form.php?action=update&student_id=<?php echo $que2['id']; ?>">Edit</a></td>
                <td><img src="image/<?php echo $que2['image']?>" alt="" width="100" height="80"></td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>