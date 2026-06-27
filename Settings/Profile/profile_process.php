<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../Registration/registration.php");
    exit();
}

require_once '../../Registration/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int)$_SESSION['user_id'];
    
    // Sanitize data inputs
    $fname = mysqli_real_escape_string($conn, trim($_POST['fname']));
    $lname = mysqli_real_escape_string($conn, trim($_POST['lname']));
    $mname = mysqli_real_escape_string($conn, trim($_POST['mname']));
    $cellphone_no = mysqli_real_escape_string($conn, trim($_POST['cellphone_no']));
    $birthday = mysqli_real_escape_string($conn, $_POST['birthday']);
    $age = (int)$_POST['age'];
    $civil_status = mysqli_real_escape_string($conn, $_POST['civil_status']);
    $health_status = mysqli_real_escape_string($conn, $_POST['health_status']);

    // (Include your profile pic file upload logic block here if applicable...)

    // Database update query
    $query = "UPDATE tblusers SET 
                fname = '$fname', 
                lname = '$lname', 
                mname = '$mname', 
                cellphone_no = '$cellphone_no',
                birthday = '$birthday',
                age = $age,
                civil_status = '$civil_status',
                health_status = '$health_status'
              WHERE user_id = $user_id";

    if (mysqli_query($conn, $query)) {
        $_SESSION['success_message'] = "Profile updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating profile: " . mysqli_error($conn);
    }

    header("Location: profile.php");
    exit();
}