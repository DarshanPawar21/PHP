<?php

$con = mysqli_connect("localhost", "root", "", "ecommerce") or die("connection failed !");


if ($con) {
    echo "connection successfuly !";
}

if (isset($_POST['submit'])) {
    $name = $_POST['FirstName'];
    $phone = $_POST['Phone'];
    $gender = $_POST['gender'];
    @$quali = $_POST['quali'];
    $quali_filter = implode(",",$quali);
    $que = "insert into student(`name`,`phone`,`gender`,`qualifaction`) values('$name','$phone','$gender','$quali_filter')";
    mysqli_query($con, $que) or die("Query failed !");
}
;

// if (isset($_GET['action']) == 'update') {
//     $student_id = $_GET['student_id'];
//     $que = "select * from student where id = '$student_id'";
//     @$name = $_POST['FirstName'];
//     @$phone = $_POST['Phone'];
//     @$gender = $_POST['gender'];
//     @$quali_update = $_POST['Quali'];
//     @$quali_filter_update = explode(",",$quali);
//     print_r($quali_filter_update);
//     exit;
//     $que1 = mysqli_query($con, $que) or die("connection failed  1!");
//     $que2 = mysqli_fetch_array($que1) or die("connection failed 2!");
//     $que4 = "update student set name = '$name',phone = '$phone',gender = '$gender',qualifactio = '$quali_update' where id = '$student_id'";
//     mysqli_query($con, $que4) or die("connection failed  1!");
// }
// ;


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Form</title>
</head>

<body>
    <a href="view.php">View link</a>
    <form method="post">
        <table border="1" width="600">
            <tr>
                <td>Name</td>
                <td><input type="text" name="FirstName" value=<?php echo @$que2['name'] ?>></td>
            </tr>
            <tr>
                <td>Phone</td>
                <td><input type="text" name="Phone" value=<?php echo @$que2['phone'] ?>></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td>
                    <input type="radio" name="gender" value="Male" <?php if (@$que2['gender'] == 'Male') {
                        echo 'checked';
                    } ?>>Male
                    <input type="radio" name="gender" value="Female" <?php if (@$que2['gender'] == 'Female') {
                        echo 'checked';
                    } ?>>Female
                </td>
            </tr>
            <tr>
                <td>
                    Qualification
                </td>
                <td>
                    <input type="checkbox" name="quali[]" value="10th">10<sup>th</sup> Pass
                    <input type="checkbox" name="quali[]" value="12th">12<sup>th</sup> Pass
                    <input type="checkbox" name="quali[]" value="graduation">Graduation
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <?php if (isset($_GET['action']) && $_GET['action'] == 'update') { ?>
                        <button type="submit" name="update" value="update">Update</button>
                    <?php } else { ?>
                        <button type="submit" name="submit" value="submit">Submit</button>
                    <?php } ?>
                </td>
            </tr>
        </table>
    </form>
</body>

</html>