<?php
session_start();
include "DatabaseConct.php";

// ✅ Step 1: If already logged in as Admin
if (isset($_SESSION["UserType"]) && $_SESSION["UserType"] === "Admin") {
    header("Location: AdminPortal.php");
    exit;
}

// ✅ Step 2: If cookie exists, verify from database
if (isset($_COOKIE["remember_token"])) {
    $token = $_COOKIE["remember_token"];
    $query = "SELECT * FROM User WHERE RememberToken = '$token' AND UserType = 'Admin'";
    $result = $connection->query($query);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION["UserID"] = $user["UserID"];
        $_SESSION["UserType"] = $user["UserType"];
        header("Location: AdminPortal.php");
        exit;
    }
}

// ✅ Step 3: If not logged in at all → go to Login
header("Location: Login.php?role=Admin");
exit;
?>
