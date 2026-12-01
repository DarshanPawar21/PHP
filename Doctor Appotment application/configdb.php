<?php 
// $con = mysqli_connect("localhost", "root", "", "doctor_appointment_db") or die("Connection failed!");
    @session_start();
    $host = "localhost";
    $user_name = "root";
    $password = "";
    $db_name = "doctor_appointment_db";

    $con = mysqli_connect($host,$user_name,$password,$db_name) or die("Connection failed!");

?>