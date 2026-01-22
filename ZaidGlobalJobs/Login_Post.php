<?php
session_start();
include "DatabaseConct.php";

$email = $_POST['Email'] ?? '';
$password = $_POST['Password'] ?? '';


$query = "SELECT * FROM User WHERE Email=? AND Password=?";
$stmt  = $connection->prepare($query);
$stmt->bind_param("ss", $email, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    $_SESSION['logged_in']  = true;
    $_SESSION["user_id"] = $user["UserID"];
    $_SESSION['user_email'] = $user['Email'];
    $_SESSION['user_type']  = $user['UserType'];

    // ✅ ROLE → PAGE MAPPING
    $role_pages = [
        'Admin'      => 'AdminPortal.php',
        'Agent'      => 'AgentPortal.php',
        'Company'    => 'JobPortal.php',
        'JobOwner'   => 'JobPortal.php'
    ];

    $userType = trim($user['UserType']);

    if (array_key_exists($userType, $role_pages)) {
        header("Location: " . $role_pages[$userType]);
        exit();
    } else {
        header("Location: Login.php?error=invalid_role");
        exit();
    }

} else {
    header("Location: Login.php?error=invalid_login");
    exit();
}
?>
