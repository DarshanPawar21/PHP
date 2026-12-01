<?php

    include("configdb.php");
    $quary = "SELECT * FROM doctor";
    $user_array = mysqli_query($con,$quary);
    $fetch = mysqli_num_rows($user_array);






?>
<aside class="sidebar" id="sidebar">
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
            <span class="nav-count"><?php echo $fetch ?></span>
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
</aside>