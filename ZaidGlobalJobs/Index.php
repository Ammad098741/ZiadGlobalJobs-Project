<?php
session_start();
include "DatabaseConct.php";

// Auto-login cookie check (same as before)
function autoLogin($type, $connection) {
    if (isset($_COOKIE["remember_token"])) {
        $token = $_COOKIE["remember_token"];
        $query = "SELECT * FROM User WHERE RememberToken = '$token' AND UserType = '$type'";
        $result = $connection->query($query);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION["UserID"] = $row["UserID"];
            $_SESSION["UserType"] = $row["UserType"];
            
            if ($type == "Admin") header("Location: AdminPortal.php");
            if ($type == "Agent") header("Location: AgentPortal.php");
            if ($type == "Company") header("Location: CompanyPortal.php");
            exit;
        }
    }
    header("Location: Login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Zaid Global Jobs | Home</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Poppins", Arial, sans-serif;
      background: linear-gradient(135deg, #e8f9ff, #ffffff);
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
    }

    /* Navbar */
    nav {
      width: 100%;
      background: linear-gradient(90deg, #0066ff, #00c6ff);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 30px;
      box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
    }

    nav img {
      height: 45px;
      width: auto;
      border-radius: 10px;
      background: white;
      padding: 5px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    nav div {
      display: flex;
      gap: 15px;
    }

    nav button {
      background: transparent;
      border: 2px solid rgba(255, 255, 255, 0.8);
      color: white;
      font-weight: 600;
      padding: 8px 15px;
      border-radius: 25px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    nav button:hover {
      background: white;
      color: #007aff;
      transform: translateY(-2px);
    }

    /* Main Section */
    .main-section {
      margin-top: 80px;
      text-align: center;
    }

    .main-section h1 {
      font-size: 2rem;
      margin-bottom: 30px;
      background: linear-gradient(90deg, #173b61, #00c6ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Button Container */
    .button-container {
      display: flex;
      gap: 25px;
      flex-wrap: wrap;
      justify-content: center;
    }

    /* Individual Buttons as Cards */
    .role-card {
      width: 220px;
      height: 180px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.2);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(10px);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      color: white;
      font-weight: 600;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .role-card::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: linear-gradient(135deg, rgba(255,255,255,0.15), rgba(255,255,255,0));
      z-index: 0;
    }

    .role-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .role-card i {
      font-size: 40px;
      margin-bottom: 10px;
      z-index: 1;
    }

    .role-card span {
      font-size: 18px;
      z-index: 1;
    }

    /* Unique Gradients */
    .admin {
      background: linear-gradient(135deg, #ff6a00, #ee0979);
    }

    .agent {
      background: linear-gradient(135deg, #0072ff, #00c6ff);
    }

    .company {
      background: linear-gradient(135deg, #11998e, #38ef7d);
    }

    .Employee {
      background: linear-gradient(135deg, #d128f7ff, #510840ff);
    }

    @media (max-width: 700px) {
      .role-card {
        width: 90%;
        max-width: 300px;
      }
    }
  </style>

  <!-- Add Font Awesome for icons -->
  <script src="https://kit.fontawesome.com/a2d5b5b5b9.js" crossorigin="anonymous"></script>
</head>
<body>
  <nav>
    <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
    <div>
      <button onclick="window.location.href='Index.php'">Home</button>
      <button onclick="window.location.href='Registration.php'">Registration</button>
      <button onclick="window.location.href='Contact.php'">Contact</button>
    </div>
  </nav>

  <section class="main-section">
    <h1>Welcome to Zaid Global Jobs</h1>

    <div class="button-container">
      <a href="startAsAdmin.php" class="role-card admin">
        <i class="fas fa-user-shield"></i>
        <span>Start as Admin</span>
      </a>

      <a href="startAsAgent.php" class="role-card agent">
        <i class="fas fa-user-tie"></i>
        <span>Start as Agent</span>
      </a>

      <a href="Login.php?role=company" class="role-card company">
        <i class="fas fa-building"></i>
        <span>Start as Company</span>
      </a>

      <a href="JobFeed.php?role=employee" class="role-card Employee">
        <i class="fas fa-building"></i>
        <span>Start as Employee</span>
      </a>

      </a>
    </div>
  </section>
</body>
</html>
