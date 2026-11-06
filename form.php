<?php

$con = mysqli_connect("localhost", "root", "", "ecommerce") or die("Connection failed!");

if (isset($_POST['submit'])) {
    $name = $_POST['FirstName'];
    $phone = $_POST['Phone'];
    $gender = $_POST['gender'] ?? '';
    $quali = $_POST['quali'] ?? [];
    $city = $_POST['city'];
    $image = $_FILES['image']['name'];

    if ($image != "") {
        move_uploaded_file($_FILES['image']['tmp_name'], "image/" . $image);
    }

    $quali_string = implode(",", $quali);
    
    if (isset($_GET['action']) && $_GET['action'] == 'update') {
        $student_id = $_GET['student_id'];
        $Get_query = "SELECT * FROM student WHERE id = '$student_id'";
        $Connect = mysqli_query($con, $Get_query);
        $que2 = mysqli_fetch_array($Connect);
        
        if ($image == "") {
            $image = $que2['image'];
        } else {
            if (file_exists("image/" . $que2['image']) && !empty($que2['image'])) {
                @unlink("image/" . $que2['image']);
            }
        }
        
        $que = "UPDATE student SET name = '$name', phone = '$phone', gender = '$gender', qualifaction = '$quali_string', city = '$city', image = '$image' WHERE id = '$student_id'";
        mysqli_query($con, $que) or die("Query failed!");
        header('location: form.php');
        exit;
    } else {
        $que = "INSERT INTO student (`name`, `phone`, `gender`, `qualifaction`, `city`, `image`) VALUES ('$name', '$phone', '$gender', '$quali_string', '$city', '$image')";
        mysqli_query($con, $que) or die("Query failed!");
        header('location: form.php');
        exit;
    }
}

$que2 = null;
$queli_filter = [];

if (isset($_GET['action']) && $_GET['action'] == 'update') {
    $student_id = $_GET['student_id'];
    $Get_query = "SELECT * FROM student WHERE id = '$student_id'";
    $Connect = mysqli_query($con, $Get_query);
    $que2 = mysqli_fetch_array($Connect);
    $quali_filter_update = $que2['qualifaction'] ?? '';
    $queli_filter = explode(",", $quali_filter_update);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-primary fw-bold mb-0">
                        <?php echo (isset($_GET['action']) && $_GET['action'] == 'update') ? 'Update Student Record' : 'Student Registration'; ?>
                    </h4>
                    <a href="view.php" class="btn btn-outline-secondary btn-sm">View Students List &rarr;</a>
                </div>

                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4">
                        <form method="post" enctype="multipart/form-data">
                            
                            <!-- Name Field -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" name="FirstName" class="form-control" placeholder="Enter full name" value="<?php echo htmlspecialchars($que2['name'] ?? ''); ?>" required>
                            </div>

                            <!-- Phone Field -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="text" name="Phone" class="form-control" placeholder="Enter phone number" value="<?php echo htmlspecialchars($que2['phone'] ?? ''); ?>" required>
                            </div>

                            <!-- Gender Field -->
                            <div class="mb-3">
                                <label class="form-label d-block fw-semibold">Gender</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="Male" <?php if (($que2['gender'] ?? '') == 'Male') echo 'checked'; ?> required>
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="Female" <?php if (($que2['gender'] ?? '') == 'Female') echo 'checked'; ?>>
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                            </div>

                            <!-- Qualification Field -->
                            <div class="mb-3">
                                <label class="form-label d-block fw-semibold">Qualification</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="quali[]" id="q10" value="10th" <?php if (in_array("10th", $queli_filter)) echo "checked"; ?>>
                                    <label class="form-check-label" for="q10">10<sup>th</sup> Pass</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="quali[]" id="q12" value="12th" <?php if (in_array("12th", $queli_filter)) echo "checked"; ?>>
                                    <label class="form-check-label" for="q12">12<sup>th</sup> Pass</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="quali[]" id="qgrad" value="graduation" <?php if (in_array("graduation", $queli_filter)) echo "checked"; ?>>
                                    <label class="form-check-label" for="qgrad">Graduation</label>
                                </div>
                            </div>

                            <!-- City Field -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Select City</label>
                                <?php $city_data = array('Surat', 'Ahmdabad', 'Rajkot'); ?>
                                <select name="city" class="form-select" required>
                                    <option value="">-- Choose City --</option>
                                    <?php foreach ($city_data as $val) { ?>
                                        <option value="<?php echo $val; ?>" <?php if (($que2['city'] ?? '') == $val) echo "selected"; ?>>
                                            <?php echo $val; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Upload Profile Image</label>
                                <input type="file" name="image" class="form-control">
                                <?php if (isset($_GET['action']) && $_GET['action'] == 'update' && !empty($que2['image'])) { ?>
                                    <div class="mt-2 d-flex align-items-center gap-2">
                                        <span class="text-muted small">Current Image:</span>
                                        <img src="image/<?php echo $que2['image']; ?>" class="rounded border shadow-sm" width="60" height="60" style="object-fit: cover;">
                                    </div>
                                <?php } ?>
                            </div>  
                            <div class="d-grid">
                                <?php if (isset($_GET['action']) && $_GET['action'] == 'update') { ?>
                                    <button type="submit" name="submit" value="update" class="btn btn-warning fw-bold text-white">Update Record</button>
                                <?php } else { ?>
                                    <button type="submit" name="submit" value="submit" class="btn btn-primary fw-bold">Submit Registration</button>
                                <?php } ?>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>