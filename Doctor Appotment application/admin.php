<?php
session_start();

$con = mysqli_connect("localhost", "root", "", "doctor_appointment_db") or die("Connection failed!");


if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // $insert = "INSERT INTO admin (`email`,`password`) values ('$email', '$password')";
    $check = "select * from admin";
    $fetch = mysqli_query($con, $check) or die("Insert failed !");
    $fetch_array = mysqli_fetch_array($fetch);
    $_admin_email = $fetch_array['email'];
    $_admin_password = $fetch_array['password'];

    if ($email == $_admin_email && $password == $_admin_password) {
        header("Location: admin_dashboard.php");
        exit;
    } else {
        echo '<script>alert("Email or password is wrong ! ");
                window.location.replace("admin.php");
        </script>';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Sign In</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="./login.css">
</head>

<body>
    <div class="admin-login-card">
        <span class="admin-badge">Admin Portal</span>
        <h1 class="admin-title">Sign In</h1>
        <p class="admin-subtitle">Enter your admin credentials to continue.</p>

        <div id="alertBox" class="alert alert-danger d-none py-2 px-3 small" role="alert"></div>

        <form id="adminLoginForm" method="post" novalidate>
            <div class="mb-3">
                <label for="adminEmail" class="form-label fw-medium small">Admin Email</label>
                <input type="email" class="form-control" id="adminEmail" name="email" placeholder="admin@example.com"
                    required />
            </div>

            <div class="mb-3">
                <label for="adminPassword" class="form-label fw-medium small">Password</label>
                <div class="password-wrapper">
                    <input type="password" class="form-control"  id="adminPassword" name="password"
                        placeholder="Enter password" required />
                    <button type="button" class="toggle-password-btn" id="togglePassword" aria-label="Show password">
                        Show
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check m-0">
                    <input class="form-check-input" type="checkbox" id="rememberAdmin" />
                    <label class="form-check-label small text-secondary" for="rememberAdmin">
                        Remember me
                    </label>
                </div>
                <a href="/admin/forgot-password" class="small text-decoration-none text-secondary">
                    Forgot password?
                </a>
            </div>

            <button type="submit" class="btn btn-admin-signin" id="submitBtn" name="submit">
                Sign In
            </button>
        </form>
    </div>
</body>

</html>