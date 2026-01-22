<?php
session_start();
include('DatabaseConct.php');

/* ==============================
   SECURITY CHECK
============================== */
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'Admin') {
    header("Location: Login.php");
    exit();
}

/* ==============================
   UPDATE STATUS LOGIC (CORE)
============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id'])) {

    $id = intval($_POST['id']);
    $action = $_POST['action'];

    if ($action === 'approve') {
        $sql = "
            UPDATE job_applications 
            SET 
                status = 'Processed'
            WHERE applicant_id = $id
        ";
    } 
    elseif ($action === 'reject') {
        $sql = "
            UPDATE job_applications 
            SET status = 'Rejected'
            WHERE applicant_id = $id
        ";
    }

    mysqli_query($connection, $sql);

    // Prevent form resubmission
    header("Location: status.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status</title>
</head>
<body>
    
        <!-- <?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'Admin') {
    header("Location: Login.php");
    exit();
}
?> -->


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Zaid Global Jobs - Admin Portal</title>

  <!-- Remix Icons -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">


  <style>
    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      background: linear-gradient(135deg, #e8f9ff, #f7feff);
    }

    nav {
      background: linear-gradient(90deg, #0066ff, #00c6ff);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 15px rgba(0,0,0,0.1);
    }

    nav img {
      height: 45px;
      background: white;
      padding: 5px;
      border-radius: 10px;
    }

    nav button {
      background: transparent;
      border: 2px solid white;
      color: white;
      padding: 8px 16px;
      margin-left: 10px;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s ease;
    }

    nav button:hover {
      background: white;
      color: #007aff;
    }

    h1 {
      text-align: center;
      margin: 30px 0;
      color: #007bff;
    }

    .features {
      max-width: 1100px;
      margin: auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      padding: 10px 20px 40px;
    }

    .card {
      background: white;
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.08);
      text-align: center;
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0px 15px 30px rgba(0,0,0,0.15);
    }

    .icon {
      font-size: 40px;
      color: #007bff;
      margin-bottom: 10px;
    }

    .card h3 {
      margin: 10px 0;
      color: #333;
    }

    .card p {
      font-size: 14px;
      color: #666;
    }

    .card button {
      margin-top: 15px;
      padding: 10px 20px;
      background: linear-gradient(90deg, #007bff, #00c3ff);
      border: none;
      color: white;
      border-radius: 30px;
      font-size: 15px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .card button:hover {
      background: linear-gradient(90deg, #0066cc, #00aaff);
    }
  </style>
</head>
<body>

<nav>
  <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
  <div>
    <button onclick="window.location.href='Index.php'">Home</button>
    <button onclick="window.location.href='AdminPortal.php'">Portal</button>
    <button onclick="window.location.href='AdminProfile.php'">Profile</button>
  </div>
</nav>

<h1>Welcome to System Status</h1>

<div class="features">

  

  <div class="card">
    <div class="icon"><i class="ri-briefcase-4-line"></i></div>
    <h3>Jobs Posted</h3>
    <p>View all jobs posted by companies and agents.</p>
    <a href="PostedJobs.php"> <button>View Jobs</button> </a>
  </div>

  <div class="card">
    <div class="icon"><i class="ri-file-list-3-line"></i></div>
    <h3>Applications</h3>
    <p>Check all job applications submitted by agents.</p>
    <a href="ApplicationPreview.php"> <button>View Applications</button> </a>
  </div>

  <div class="card">
    <div class="icon"><i class="ri-check-double-line"></i></div>
    <h3>Approvals</h3>
    <p>Approve or reject pending job and user requests.</p>
   <a href="Approvals.php"> <button>Check Approvals</button> </a>
  </div>

   <div class="card">
    <div class="icon"><i class="ri-wallet-3-line"></i></div>
    <h3>Payment Status</h3>
    <p>Check all Payment status here.</p>
    <button>Payment Status</button>
  </div>


</div>

</body>
</html>