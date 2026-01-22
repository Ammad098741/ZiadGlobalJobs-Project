<?php
session_start();
include "DatabaseConct.php";

if (isset($_SESSION["UserType"]) && $_SESSION["UserType"] === "Company") {
    header("Location: JobPortal.php");
    exit;
}

if (isset($_COOKIE["remember_token"])) {
    $token = $_COOKIE["remember_token"];
    $query = "SELECT * FROM User WHERE RememberToken = '$token' AND UserType = 'Company'";
    $result = $connection->query($query);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION["UserID"] = $user["UserID"];
        $_SESSION["UserType"] = $user["UserType"];
        header("Location: JobPortal.php");
        exit;
    }
}

header("Location: Login.php?role=Company");
exit;
?>
