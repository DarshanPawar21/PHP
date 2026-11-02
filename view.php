<?php

$con = mysqli_connect("localhost", "root", "", "ecommerce") or die("connection failed !");

if (isset($_GET['action'])== 'delete') {
    $id = $_GET['student_id'];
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
    <table border="1" width="600">
        <tr>
            <td>ID</td>
            <td>Name</td>
            <td>Phone</td>
            <td>Gender</td>
            <td>Qualifiction</td>
            <td colspan="2">Action</td>
        </tr>
        <?php while ($que2 = mysqli_fetch_array($que1)) { ?>
            <tr>
                <td><?php echo $que2['id'] ?></td>
                <td><?php echo $que2['name'] ?></td>
                <td><?php echo $que2['phone'] ?></td>
                <td><?php echo $que2['gender'] ?></td>
                <td><?php echo $que2['qualifaction'] ?></td>
                <td> <a href="view.php?action=delete&student_id=<?php echo $que2['id']; ?>">Delete</td>
                <td> <a href="form.php?action=update&student_id=<?php echo $que2['id']; ?>">Edit</td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>