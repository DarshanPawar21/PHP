<?php
include("configdb.php");

$id = (int) $_GET['id'];
$doc = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM doctor WHERE id = $id"));

if (isset($_POST['update-doctor'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob   = $_POST['DOB'];
    $gender = $_POST['gender'];
    $dept  = $_POST['department'];
    $qual  = $_POST['qualification'];

    mysqli_query($con, "UPDATE doctor SET name='$name', email='$email', phone='$phone', DOB='$dob',
        gender='$gender', department='$dept', qualification='$qual' WHERE id=$id") or die("Update failed");

    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Doctor</title>
    <link rel="stylesheet" href="./admin.css?v=2">
</head>
<body>
    <div class="dashboard">
        <section class="panel">
            <form class="doctor-form" method="post">
                <div class="modal-header">
                    <div>
                        <p class="eyebrow">Doctor details</p>
                        <h2>Update Doctor</h2>
                    </div>
                </div>

                <div class="form-grid">
                    <label class="form-field"><span>Full Name</span>
                        <input type="text" name="name" value="<?php echo $doc['name'] ?>" required></label>
                    <label class="form-field"><span>Email Address</span>
                        <input type="email" name="email" value="<?php echo $doc['email'] ?>" required></label>
                    <label class="form-field"><span>Phone Number</span>
                        <input type="tel" name="phone" value="<?php echo $doc['phone'] ?>" required></label>
                    <label class="form-field"><span>Date of Birth</span>
                        <input type="date" name="DOB" value="<?php echo $doc['DOB'] ?>" required></label>
                    <label class="form-field"><span>Gender</span>
                        <select name="gender">
                            <?php foreach (['Male', 'Female', 'Other'] as $g) { ?>
                                <option value="<?php echo $g ?>" <?php echo $doc['gender'] === $g ? 'selected' : '' ?>><?php echo $g ?></option>
                            <?php } ?>
                        </select></label>
                    <label class="form-field"><span>Department</span>
                        <input type="text" name="department" value="<?php echo $doc['department'] ?>" required></label>
                    <label class="form-field"><span>Qualification</span>
                        <input type="text" name="qualification" value="<?php echo $doc['qualification'] ?>" required></label>
                </div>

                <div class="modal-actions">
                    <a class="secondary-button" href="admin_dashboard.php" style="display:grid;place-items:center;text-decoration:none;">Cancel</a>
                    <button class="primary-button" type="submit" name="update-doctor">Update Doctor</button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>