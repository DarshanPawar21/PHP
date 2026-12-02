<?php

include("configdb.php");
// include("admin.css");
$quary = "SELECT * FROM doctor";
$user_array = mysqli_query($con, $quary);
$fetch = mysqli_num_rows($user_array);
?>
