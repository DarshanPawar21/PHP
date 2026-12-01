<?php

include("configdb.php");

if (empty($_SESSION['admindata'])) {
    header("Location: admin.php");
}
if (isset($_GET['action']) == 'delete') {
    $id = $_GET['doctor_id'];
    $delete_quary = "delete from doctor where id = $id";
    mysqli_query($con, $delete_quary) or die("Quary failed !");
}

if (isset($_GET['action']) == "update") {
    $id = $_GET['doctor_id'];

    @$doctor_name = $_GET['update_name'];
    @$doctor_email = $_GET['update_email'];
    @$doctor_phone = $_GET['update_phone'];
    @$doctor_DOB = $_GET['update_DOB'];
    @$doctor_gender = $_GET['update_gender'];
    @$doctor_department = $_GET['update_department'];
    @$doctor_qualification = $_GET['update_qualifiction'];
    @$doctor_image = $_GET['update_photo'];

    $update_quary = "UPDATE doctor SET name = '$doctor_name', email = '$doctor_email, phone = '$doctor_phone', DOB = '$doctor_DOB', gender = '$doctor_gender', department = '$doctor_department', qualification = '$doctor_qualification', image = '$doctor_image' WHERE id = '$id'";


}

$admin_data = "SELECT * FROM admin";
$admin_fetching = mysqli_query($con, $admin_data);
$admin = mysqli_fetch_array($admin_fetching);

@$all_doctor = "SELECT * FROM doctor";
@$all_doctor_data = mysqli_query($con, $all_doctor);
// @$all_Doctor_fetchall = mysqli_fetch_array($all_doctor_data);

// echo @$all_Doctor_fetchall['status'];
// print_r($all_Doctor_fetchall);

// exit;
if (isset($_POST['btn-doctor'])) {
    $doctor_name = $_POST['name'];
    $doctor_email = $_POST['email'];
    $doctor_phone = $_POST['phone'];
    $doctor_DOB = $_POST['DOB'];
    $doctor_gender = $_POST['gender'];
    $doctor_Department = $_POST['department'];
    $doctor_Qualification = $_POST['qualification'];
    $doctor_password = $_POST['password'];
    $doctor_image = $_FILES['photo']['name'];


    if ($doctor_image != "") {
        move_uploaded_file(@$_FILES['photo']['tmp_name'], "image/" . $doctor_image);

    }
    $check_user = "SELECT * FROM doctor WHERE email = '$doctor_email'";
    $users = mysqli_query($con, $check_user);

    @$email = mysqli_fetch_array($users)['email'];

    if ($email === $doctor_email) {
        echo "this personal is allready exist !";
        // header("Location: admin.php");
    } else {
        $input_data = "INSERT INTO doctor (`name`,`email`,`phone`,`DOB`,`gender`,`department`,`qualification`,`password`,`image`) VALUES ('$doctor_name','$doctor_email','$doctor_phone','$doctor_DOB','$doctor_gender','$doctor_Department','$doctor_Qualification','$doctor_password','$doctor_image')";
        mysqli_query($con, $input_data) or die("input failed !");
    }

}
;



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="./admin.css?v=2">
</head>

<body>
    <div class="app-shell">
        <!-- <aside class="sidebar" id="sidebar">
            <a class="brand" href="admin_dashboard.php" aria-label="MediCare dashboard">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        <path class="brand-cross" d="M11 7h2v3h3v2h-3v3h-2v-3H8v-2h3z" />
                    </svg>
                </span>
                <span>Medi<span>Care</span></span>
            </a>

            <nav class="side-nav" aria-label="Main navigation">
                <button class="nav-item active" type="button" data-page="overview">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                    </svg>
                    <span>Overview</span>
                </button>
                <button class="nav-item" type="button" data-page="doctors">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M12 12a4 4 0 100-8 4 4 0 000 8zm0 2c-4.42 0-8 2.01-8 4.5V21h16v-2.5c0-2.49-3.58-4.5-8-4.5zm8-10h-2v3h-3v2h3v3h2v-3h3V7h-3V4z" />
                    </svg>
                    <span>Doctors</span>
                    <span class="nav-count">12</span>
                </button>
                <button class="nav-item" type="button" data-page="patients">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V20h14v-3.5C15 14.17 10.33 13 8 13zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V20h6v-3.5c0-2.33-4.67-3.5-7-3.5z" />
                    </svg>
                    <span>Patients</span>
                </button>
                <button class="nav-item" type="button" data-page="appointments">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20a2 2 0 002 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zM7 11h5v5H7z" />
                    </svg>
                    <span>Appointments</span>
                </button>
            </nav>

            <div class="sidebar-footer">
                <button class="nav-item" type="button">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M19.14 12.94c.04-.31.06-.63.06-.94s-.02-.63-.07-.94l2.03-1.58a.49.49 0 00.12-.61l-1.92-3.32a.49.49 0 00-.59-.22l-2.39.96c-.5-.38-1.04-.7-1.62-.94L14.4 2.8a.48.48 0 00-.48-.4h-3.84a.48.48 0 00-.48.4l-.37 2.55c-.58.24-1.12.56-1.62.94l-2.39-.96a.49.49 0 00-.59.22L2.71 8.87a.49.49 0 00.12.61l2.03 1.58c-.05.31-.09.63-.09.94s.03.63.08.94l-2.02 1.58a.49.49 0 00-.12.61l1.92 3.32c.12.22.37.31.59.22l2.39-.96c.5.38 1.04.7 1.62.94l.37 2.55c.04.24.24.4.48.4h3.84c.24 0 .44-.16.48-.4l.37-2.55c.58-.24 1.12-.56 1.62-.94l2.39.96c.22.09.47 0 .59-.22l1.92-3.32a.49.49 0 00-.12-.61l-2.03-1.58zM12 15.5A3.5 3.5 0 1112 8a3.5 3.5 0 010 7.5z" />
                    </svg>
                    <span>Settings</span>
                </button>
                <div class="admin-profile">
                    <div class="avatar">A</div>
                    <div>
                        <strong>Administrator</strong>
                        <small><?php echo $admin['email']; ?></small>
                    </div>
                </div>
            </div>
        </aside> -->
        <?php include("navigation.php") ?>

        <main class="main-content">
            <header class="topbar">
                <button class="menu-button" id="menuButton" type="button" aria-label="Toggle menu"
                    aria-expanded="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z" />
                    </svg>
                </button>
                <div>
                    <p class="eyebrow">Monday, 24 November</p>
                    <h1>Good morning, Admin</h1>
                </div>
                <div class="topbar-actions">
                    <button class="icon-button" type="button" aria-label="Notifications">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M18 16v-5c0-3.07-1.64-5.64-4.5-6.32V4a1.5 1.5 0 00-3 0v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-6 4a2 2 0 002-2h-4a2 2 0 002 2z" />
                        </svg>
                        <span class="notification-dot"></span>
                    </button>
                    <a class="logout-button" href="./admin.php">Log out</a>
                </div>
            </header>

            <div class="dashboard" id="overviewPage">
                <section class="stats-grid" aria-label="Dashboard statistics">
                    <article class="stat-card">
                        <div class="stat-icon blue">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M12 12a4 4 0 100-8 4 4 0 000 8zm0 2c-4.42 0-8 2.01-8 4.5V21h16v-2.5c0-2.49-3.58-4.5-8-4.5z" />
                            </svg>
                        </div>
                        <div><span>Total Doctors</span><strong><?php echo mysqli_num_rows($all_doctor_data) ?></strong>
                        </div>
                        <span class="trend positive">+2 this month</span>
                    </article>
                    <article class="stat-card">
                        <div class="stat-icon mint">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V20h14v-3.5C15 14.17 10.33 13 8 13zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V20h6v-3.5c0-2.33-4.67-3.5-7-3.5z" />
                            </svg>
                        </div>
                        <div><span>Total Patients</span><strong>248</strong></div>
                        <span class="trend positive">+18 this week</span>
                    </article>
                    <article class="stat-card">
                        <div class="stat-icon peach">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20a2 2 0 002 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z" />
                            </svg>
                        </div>
                        <div><span>Appointments</span><strong>36</strong></div>
                        <span class="trend neutral">8 today</span>
                    </article>
                </section>

                <section class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Directory</p>
                            <h2>Doctor Management</h2>
                        </div>
                        <button class="primary-button" id="openDoctorForm" type="button">
                            <span>+</span> Add Doctor
                        </button>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Availability</th>
                                    <th>Status</th>
                                    <!-- <th>Action</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($user = mysqli_fetch_array($all_doctor_data)) { ?>
                                    <tr>
                                        <td>
                                            <div class="doctor"><span class="doctor-avatar violet">DR</span>
                                                <div>
                                                    <strong><?php echo $user['name'] ?></strong><small><?php echo $user['email'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo $user['qualification'] ?></td>
                                        <td>Mon - Fri</td>
                                        <?php if ($user['status'] == 'Deactive') { ?>
                                            <td><span class="status inactive-status "><?php echo $user['status'] ?></span></td>
                                        <?php } else { ?>
                                            <td><span class="status active-status"><?php echo $user['status'] ?></span></td>
                                        <?php } ?>
                                        <!-- <td>
                                            <div class="action-menu">
                                                <div class="action-dropdown">
                                                    <button type="button" class="dropdown-item edit-btn ">✏️ Edit</button>
                                                    <a type="submit" href="admin_dashboard.php?action=delete&doctor_id=<?php echo $user['id'] ?>" class="dropdown-item btn delete-btn">🗑️Delete</a>
                                                </div>
                                            </div>
                                        </td> -->
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
            <?php include("doctor.php") ?>
        </main>
    </div>

    <dialog class="doctor-modal" id="doctorModal">
        <form class="doctor-form" method="post" enctype="multipart/form-data" id="doctorForm">
            <div class="modal-header">
                <div>
                    <p class="eyebrow">Doctor details</p>
                    <h2>Add New Doctor</h2>
                </div>
                <button class="modal-close" id="closeDoctorForm" type="button" aria-label="Close">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M18.3 5.71a1 1 0 00-1.41 0L12 10.59 7.11 5.7A1 1 0 105.7 7.11L10.59 12 5.7 16.89a1 1 0 101.41 1.41L12 13.41l4.89 4.89a1 1 0 001.41-1.41L13.41 12l4.89-4.89a1 1 0 000-1.4z" />
                    </svg>
                </button>
            </div>

            <div class="form-grid">
                <label class="form-field">
                    <span>Full Name</span>
                    <input type="text" name="name" placeholder="Enter doctor name" required>
                </label>
                <label class="form-field">
                    <span>Email Address</span>
                    <input type="email" name="email" placeholder="doctor@medicare.com" required>
                </label>
                <label class="form-field">
                    <span>Phone Number</span>
                    <input type="tel" name="phone" placeholder="+91 98765 43210" required>
                </label>
                <!-- <label class="form-field">
                    <span>Role</span>
                    <select name="role" required>
                        <option value="" selected disabled>Select role</option>
                        <option value="Doctor">Doctor</option>
                        <option value="Senior Doctor">Senior Doctor</option>
                        <option value="Consultant">Consultant</option>
                    </select>
                </label> -->
                <label class="form-field">
                    <span>Date of Birth</span>
                    <input type="date" name="DOB" required>
                </label>
                <label class="form-field">
                    <span>Gender</span>
                    <select name="gender" required>
                        <option value="" selected disabled>Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </label>
                <label class="form-field">
                    <span>Department</span>
                    <input type="text" name="department" placeholder="Cardiology" required>
                </label>
                <label class="form-field">
                    <span>Qualification</span>
                    <input type="text" name="qualification" placeholder="MBBS, MD" required>
                </label>
                <label class="form-field">
                    <span>Password</span>
                    <input type="password" name="password" minlength="6" placeholder="Create password" required>
                </label>
                <label class="form-field">
                    <span>Doctor Photo</span>
                    <input type="file" name="photo" accept="image/*">
                </label>
            </div>

            <div class="modal-actions">
                <button class="secondary-button" id="cancelDoctorForm" type="button">Cancel</button>
                <button class="primary-button" type="submit" name="btn-doctor">Save Doctor</button>
            </div>
        </form>
    </dialog>
    <!-- Edit Doctor -->
    <dialog class="doctor-modal" id="editModal">
        <form class="doctor-form" method="post">
            <div class="modal-header">
                <div>
                    <p class="eyebrow">Doctor details</p>
                    <h2>Edit Doctor</h2>
                </div>
                <button class="modal-close" id="closeEditForm" type="button" aria-label="Close">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M18.3 5.71a1 1 0 00-1.41 0L12 10.59 7.11 5.7A1 1 0 105.7 7.11L10.59 12 5.7 16.89a1 1 0 101.41 1.41L12 13.41l4.89 4.89a1 1 0 001.41-1.41L13.41 12l4.89-4.89a1 1 0 000-1.4z" />
                    </svg>
                </button>
            </div>
            <input type="hidden" name="id" id="edit_id">
            <div class="form-grid">
                <label class="form-field"><span>Full Name</span>
                    <input type="text" name="name" id="edit_name" required></label>
                <label class="form-field"><span>Email Address</span>
                    <input type="email" name="email" id="edit_email" required></label>
                <label class="form-field"><span>Phone Number</span>
                    <input type="tel" name="phone" id="edit_phone" required></label>
                <label class="form-field"><span>Date of Birth</span>
                    <input type="date" name="DOB" id="edit_dob" required></label>
                <label class="form-field"><span>Gender</span>
                    <select name="gender" id="edit_gender" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select></label>
                <label class="form-field"><span>Department</span>
                    <input type="text" name="department" id="edit_department" required></label>
                <label class="form-field"><span>Qualification</span>
                    <input type="text" name="qualification" id="edit_qualification" required></label>
            </div>
            <div class="modal-actions">
                <button class="secondary-button" id="cancelEditForm" type="button">Cancel</button>
                <button class="primary-button" type="submit" name="update-doctor">Update Doctor</button>
            </div>
        </form>
    </dialog>

    <!-- Delete confirm -->
    <dialog class="delete-modal" id="deleteModal">
        <form method="post" class="delete-modal-content">
            <input type="hidden" name="id" id="delete_id">
            <div class="delete-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 19a2 2 0 002 2h8a2 2 0 002-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" />
                </svg>
            </div>
            <h2>Delete Doctor?</h2>
            <p>Kya aap sach me <strong id="deleteName"></strong> ko delete karna chahte ho?</p>
            <div class="delete-modal-actions">
                <button class="secondary-button" id="cancelDelete" type="button">Cancel</button>
                <button class="danger-button" type="submit" name="delete-doctor">Yes, Delete</button>
            </div>
        </form>
    </dialog>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <button class="back-to-top" id="backToTop" type="button" aria-label="Scroll to top" title="Back to top">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 4l-8 8 1.41 1.41L11 7.83V20h2V7.83l5.59 5.58L20 12z" />
        </svg>
    </button>
    <dialog class="doctor-modal" id="updateModal">
        <form class="doctor-form" method="post">
            <div class="modal-header">
                <div>
                    <p class="eyebrow">Doctor details</p>
                    <h2>Update Doctor</h2>
                </div>
                <button class="modal-close" id="closeUpdateForm" type="button" aria-label="Close">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M18.3 5.71a1 1 0 00-1.41 0L12 10.59 7.11 5.7A1 1 0 105.7 7.11L10.59 12 5.7 16.89a1 1 0 101.41 1.41L12 13.41l4.89 4.89a1 1 0 001.41-1.41L13.41 12l4.89-4.89a1 1 0 000-1.4z" />
                    </svg>
                </button>
            </div>

            <input type="hidden" name="id" id="update_id">

            <div class="form-grid">
                <label class="form-field">
                    <span>Full Name</span>
                    <input type="text" name="update_name" id="update_name" placeholder="Enter doctor name">
                </label>
                <label class="form-field">
                    <span>Email Address</span>
                    <input type="email" name="update_email" id="update_email" placeholder="doctor@medicare.com">
                </label>
                <label class="form-field">
                    <span>Phone Number</span>
                    <input type="tel" name="update_phone" id="update_phone" placeholder="+91 98765 43210">
                </label>
                <label class="form-field">
                    <span>Date of Birth</span>
                    <input type="date" name="update_DOB" id="update_dob">
                </label>
                <label class="form-field">
                    <span>Gender</span>
                    <select name="update_gender" id="update_gender">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </label>
                <label class="form-field">
                    <span>Department</span>
                    <input type="text" name="update_department" id="update_department" placeholder="Cardiology">
                </label>
                <label class="form-field">
                    <span>Qualification</span>
                    <input type="text" name="update_qualification" id="update_qualification" placeholder="MBBS, MD">
                </label>
                <label class="form-field">
                    <span>Doctor Photo</span>
                    <input type="file" name="update_photo" accept="image/*">
                </label>
            </div>

            <div class="modal-actions">
                <button class="secondary-button" id="cancelUpdateForm" type="button">Cancel</button>
                <button class="primary-button" type="submit" name="update-doctor">Update Doctor</button>
            </div>
        </form>
    </dialog>
</body>
<script>
    const modal = document.getElementById('doctorModal');
    const openBtn = document.getElementById('openDoctorForm');
    const closeBtn = document.getElementById('closeDoctorForm');
    const cancelBtn = document.getElementById('cancelDoctorForm');
    const form = document.getElementById('doctorForm');

    // Add Doctor click -> modal open
    openBtn.addEventListener('click', () => modal.showModal());

    // Close aur Cancel button
    function closeModal() {
        modal.close();
        form.reset();
    }
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);

    // Backdrop (bahar) click karne par band
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // Mobile sidebar toggle
    const menuButton = document.getElementById('menuButton');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleSidebar(open) {
        sidebar.classList.toggle('open', open);
        overlay.classList.toggle('show', open);
        menuButton.setAttribute('aria-expanded', open);
    }
    menuButton.addEventListener('click', () => toggleSidebar(!sidebar.classList.contains('open')));
    overlay.addEventListener('click', () => toggleSidebar(false));

    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
        backToTop.classList.toggle('visible', window.scrollY > 250);
    }, { passive: true });
    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    function closeAllDropdowns() {
        document.querySelectorAll('.action-dropdown.show').forEach(d => d.classList.remove('show'));
    }

    document.querySelectorAll('.more-button').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const dropdown = btn.nextElementSibling;
            const isOpen = dropdown.classList.contains('show');
            closeAllDropdowns();
            if (!isOpen) {
                const rect = btn.getBoundingClientRect();
                dropdown.style.top = (rect.bottom + 6) + 'px';
                dropdown.style.left = (rect.right - 150) + 'px';
                dropdown.classList.add('show');
            }
        });
    });

    document.addEventListener('click', closeAllDropdowns);
    window.addEventListener('scroll', closeAllDropdowns, { passive: true });

    // ---------- Page switch ----------
    const pages = { overview: 'overviewPage', doctors: 'doctorsPage' };
    document.querySelectorAll('.side-nav .nav-item').forEach(btn => {
        btn.addEventListener('click', () => {
            const key = btn.dataset.page;
            if (!pages[key]) return;
            document.querySelectorAll('.side-nav .nav-item').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            Object.values(pages).forEach(id => {
                document.getElementById(id).hidden = (id !== pages[key]);
            });
            toggleSidebar(false);
            window.scrollTo({ top: 0 });
        });
    });

    document.getElementById('openDoctorForm2').addEventListener('click', () => modal.showModal());

    // ---------- Search + Pagination ----------
    const rows = [...document.querySelectorAll('#doctorRows .doctor-row')];
    const searchInput = document.getElementById('doctorSearch');
    const perPageSel = document.getElementById('perPage');
    const pagination = document.getElementById('pagination');
    const pageInfo = document.getElementById('pageInfo');
    const emptyRow = document.getElementById('doctorEmpty');
    let currentPage = 1;

    function renderDoctors() {
        const q = searchInput.value.trim().toLowerCase();
        const perPage = parseInt(perPageSel.value);
        const filtered = rows.filter(r => r.dataset.search.includes(q));
        const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
        if (currentPage > totalPages) currentPage = totalPages;

        rows.forEach(r => r.hidden = true);
        const start = (currentPage - 1) * perPage;
        filtered.slice(start, start + perPage).forEach(r => r.hidden = false);
        emptyRow.hidden = filtered.length > 0;

        pageInfo.textContent = filtered.length
            ? `Showing ${start + 1}-${Math.min(start + perPage, filtered.length)} of ${filtered.length}`
            : 'Showing 0 of 0';

        pagination.innerHTML = '';
        const addBtn = (label, page, disabled, active) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'page-btn' + (active ? ' active' : '');
            b.textContent = label;
            b.disabled = disabled;
            b.addEventListener('click', () => { currentPage = page; renderDoctors(); });
            pagination.appendChild(b);
        };
        addBtn('‹', currentPage - 1, currentPage === 1, false);
        for (let i = 1; i <= totalPages; i++) addBtn(i, i, false, i === currentPage);
        addBtn('›', currentPage + 1, currentPage === totalPages, false);
    }
    searchInput.addEventListener('input', () => { currentPage = 1; renderDoctors(); });
    perPageSel.addEventListener('change', () => { currentPage = 1; renderDoctors(); });
    renderDoctors();

    // ---------- Edit modal (sirf form bharta hai) ----------
    const editModal = document.getElementById('editModal');
    document.querySelectorAll('.edit-doctor').forEach(btn => {
        btn.addEventListener('click', () => {
            const d = btn.dataset;
            document.getElementById('edit_id').value = d.id;
            document.getElementById('edit_name').value = d.name;
            document.getElementById('edit_email').value = d.email;
            document.getElementById('edit_phone').value = d.phone;
            document.getElementById('edit_dob').value = d.dob;
            document.getElementById('edit_gender').value = d.gender;
            document.getElementById('edit_department').value = d.department;
            document.getElementById('edit_qualification').value = d.qualification;
            editModal.showModal();
        });
    });
    document.getElementById('closeEditForm').addEventListener('click', () => editModal.close());
    document.getElementById('cancelEditForm').addEventListener('click', () => editModal.close());
    editModal.addEventListener('click', e => { if (e.target === editModal) editModal.close(); });

    // ---------- Delete modal ----------
    const deleteModal = document.getElementById('deleteModal');
    document.querySelectorAll('.delete-doctor').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('delete_id').value = btn.dataset.id;
            document.getElementById('deleteName').textContent = btn.dataset.name;
            deleteModal.showModal();
        });
    });
    document.getElementById('cancelDelete').addEventListener('click', () => deleteModal.close());
    deleteModal.addEventListener('click', e => { if (e.target === deleteModal) deleteModal.close(); });
    // ---------- Update modal (sirf open / close) ----------
    const updateModal = document.getElementById('updateModal');

    document.querySelectorAll('.open-update').forEach(btn => {
        btn.addEventListener('click', () => updateModal.showModal());
    });
    document.getElementById('closeUpdateForm').addEventListener('click', () => updateModal.close());
    document.getElementById('cancelUpdateForm').addEventListener('click', () => updateModal.close());
    updateModal.addEventListener('click', e => { if (e.target === updateModal) updateModal.close(); });
</script>

</html>