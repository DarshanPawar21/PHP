<?php


$admin_data = "SELECT * FROM admin";
$admin_fetching = mysqli_query($con, $admin_data);
$admin = mysqli_fetch_array($admin_fetching);

@$all_doctor = "SELECT * FROM doctor";
@$all_doctor_data = mysqli_query($con, $all_doctor);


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
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                    </svg>
                    <input type="search" id="doctorSearch" placeholder="Search name, email, department...">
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
                            <td>
                                <!-- <div class="action-menu">
                                                <div class="action-dropdown">
                                                    <button type="button" class="dropdown-item edit-btn ">✏️ Edit</button>
                                                    <a type="submit" href="admin_dashboard.php?action=delete&doctor_id=<?php echo $user['id'] ?>" class="dropdown-item btn delete-btn">🗑️Delete</a>
                                                </div>
                                            </div> -->
                                <div class="action-menu">
                                    <button type="button" class="more-button" aria-label="Actions">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path
                                                d="M12 8a2 2 0 100-4 2 2 0 000 4zm0 2a2 2 0 100 4 2 2 0 000-4zm0 6a2 2 0 100 4 2 2 0 000-4z" />
                                        </svg>
                                    </button>

                                    <div class="action-dropdown">
                                        <a href="admin_dashboard.php?action=update&doctor_id=<?php echo $user['id'] ?>"><button type="submit" class="dropdown-item open-update">✏️ Update</button></a>
                                        <a type="button" class="dropdown-item delete-btn"href="admin_dashboard.php?action=delete&doctor_id=<?php echo $user['id'] ?>">🗑️Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>

                    <tr id="doctorEmpty" hidden>
                        <td colspan="5" class="empty-state">Koi doctor nahi mila</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="pagination-bar">
            <div class="pagination-info">
                <span id="pageInfo"></span>
                <select id="perPage" aria-label="Rows per page">
                    <option value="5">5 / page</option>
                    <option value="10">10 / page</option>
                    <option value="20">20 / page</option>
                </select>
            </div>
            <div class="pagination" id="pagination"></div>
        </div>
    </section>
</div>