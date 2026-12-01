<?php

$con = mysqli_connect("localhost", "root", "", "ecommerce") or die("connection failed !");

if (isset($_POST['submit'])) {
    $check = $_POST['allcheck'];
    // print_r($check);
    for($i = 0; $i < sizeof($check); $i++) {
        $d_id = $check[$i];
        $queary = "delete from student where `id` = '$d_id'";
        mysqli_query($con, $queary) or die("Query failed !");
    }
}

if (isset($_GET['action']) == 'delete') {
    $id = $_GET['student_id'];
    $que_delete = "select * from student where id = '$id'";
    @$que1 = mysqli_query($con, $que_delete) or die("query failed !");
    @$que3 = mysqli_fetch_array($que1);
    @$image = $que3['image'];
    @unlink("image/" . $image);
    $que2 = "delete from student where id = '$id'";
    mysqli_query($con, $que2) or die("Query failed !");
}


if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 0;
}
$per_page = 2;
$page_number = $page * $per_page;


// ye wala part serarching sabhal raha he.
if (isset($_GET['searching'])) {
    $name = $_GET['search'];
    $que = "select* from student where `name` like '%$name%'";
    // $fech = mysqli_query($con, $que_1) or die("query failed !");
} else {
    $que = "select * from student";
}
$quary1 = mysqli_query($con, $que);
$number = mysqli_num_rows($quary1);
$number2 = ceil($number / $per_page);

// ye wala part serach kiye gaye data ko pagination kar raha he with using limit key world. 
if (isset($_GET['searching'])) {
    $name = $_GET['search'];
    $que = "select* from student where `name` like '%$name%' limit $page_number,$per_page";
    // $fech = mysqli_query($con, $que_1) or die("query failed !");
} else {
    $que = "select * from student limit $page_number,$per_page";
}
// $que = "select * from student limit $page_number,$per_page";
$fech = mysqli_query($con, $que) or die("query failed !");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>table views</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
    <a href="form.php">Form link</a>
    <form method="get">
        <div>
            <input type="text" name="search">
            <input type="submit" name="searching" value="search record">
        </div>
    </form>
    <form method="post">
        <table border="1" width="1000">
            <tr>
                <td><input type="checkbox" name="allcheck" id="checkAll"><input type="submit" name="submit"
                        value="submit"></td>
                <td>ID</td>
                <td>Name</td>
                <td>Phone</td>
                <td>Gender</td>
                <td>Qualifiction</td>
                <td>City</td>
                <td colspan='2'>Action</td>
                <td>Image</td>
            </tr>
                <?php while ($que2 = mysqli_fetch_array($fech)) { ?>
                <tr>
                    <td><input type="checkbox" name="allcheck[]" value="<?php echo $que2['id']; ?>"></td>
                    <td><?php echo $que2['id'] ?></td>
                    <td><?php echo $que2['name'] ?></td>
                    <td><?php echo $que2['phone'] ?></td>
                    <td><?php echo $que2['gender'] ?></td>
                    <td><?php echo $que2['qualifaction'] ?></td>
                    <td><?php echo $que2['city'] ?></td>
                    <td><a href="view.php?action=delete&student_id=<?php echo $que2['id']; ?>">Delete</a></td>
                    <td><a href="form.php?action=update&student_id=<?php echo $que2['id']; ?>">Edit</a></td>
                    <td><img src="image/<?php echo $que2['image'] ?>" alt="" width="100" height="80"></td>
                </tr>
                <?php } ?>
            <tr align='center'>
                <td colspan="10">
                        <?php for ($i = 0; $i < $number2; $i++) { ?>
                        <a href="view.php?page=<?php echo $i ?>"><?php echo $i + 1 ?></a>
                        <?php } ?>
                </td>
            </tr>
        </table>
    </form>
    
</body>

</html>
<script>
    $("#checkAll").click(function () {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

</script>