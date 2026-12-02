<?php
$s = mysqli_real_escape_string($con, $_GET['search'] ?? '');

if (($_GET['action'] ?? '') === 'searching' && $s !== '') {
    $doctor_list = mysqli_query($con, "SELECT * FROM doctor WHERE name LIKE '%$s%'");
} else {
    $doctor_list = mysqli_query($con, "SELECT * FROM doctor");
}
?>
<div class="dashboard" id="doctorsPage" hidden>
    <section class="panel">
        <div class="panel-header">
            <div>
                <p class="eyebrow">Directory</p>
                <h2>All Doctors</h2>
            </div>
            <div class="panel-tools">
                <div class="search-box">
                    <input type="search" id="doctorSearch" placeholder="Search name...">
                    <a href="admin_dashboard.php?action=searching" id="searchLink" class="search-btn">Search</a>
                </div>
                <button class="primary-button" id="openDoctorForm2" type="button"><span>+</span> Add Doctor</button>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Doctor</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Qualification</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="doctorRows">
                    <?php while ($user = mysqli_fetch_array($doctor_list)) { ?>
                        <tr>
                            <td>
                                <div class="doctor"><span class="doctor-avatar violet">DR</span>
                                    <div>
                                        <strong><?php echo $user['name'] ?></strong><small><?php echo $user['email'] ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $user['phone'] ?></td>
                            <td><?php echo $user['department'] ?></td>
                            <td><?php echo $user['qualification'] ?></td>
                            <td>
                                <div class="action-menu">
                                    <button type="button" class="more-button" aria-label="Actions">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 8a2 2 0 100-4 2 2 0 000 4zm0 2a2 2 0 100 4 2 2 0 000-4zm0 6a2 2 0 100 4 2 2 0 000-4z" />
                                        </svg>
                                    </button>
                                    <div class="action-dropdown">
                                        <a class="dropdown-item" href="update_doctor.php?id=<?php echo $user['id'] ?>">✏️ Update</a>
                                        <a class="dropdown-item delete-btn" href="admin_dashboard.php?action=delete&doctor_id=<?php echo $user['id'] ?>">🗑️ Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</div>