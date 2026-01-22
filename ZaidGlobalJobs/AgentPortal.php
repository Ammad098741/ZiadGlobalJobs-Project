<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] !== 'Agent') {
    header("Location: Login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Agent Portal - Zaid Global Jobs</title>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
  <style>
    /* ---------------- GLOBAL ---------------- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", Arial, sans-serif;
    }

    body {
      background: linear-gradient(to bottom right, #e0f7fa, #ffffff);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      color: #333;
    }

    /* ---------------- NAVBAR ---------------- */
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

    /* ---------------- MAIN SECTION ---------------- */
    h1 {
      margin-top: 50px;
      font-size: 2rem;
      background: linear-gradient(90deg, #173b61ff, #00c6ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-align: center;
    }

    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin: 50px auto;
      width: 90%;
      max-width: 1100px;
    }

    .card {
      background: white;
      border-radius: 20px;
      padding: 30px 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .icon {
      font-size: 40px;
      margin-bottom: 15px;
      color: #007aff;
    }

    .card button {
      background: linear-gradient(45deg, #0066ff, #00c6ff);
      color: white;
      border: none;
      padding: 12px 18px;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .card button:hover {
      transform: scale(1.05);
      background: linear-gradient(45deg, #00c6ff, #0066ff);
    }

    h3 {
      margin: 10px 0;
      color: #173b61ff;
    }

    p {
      color: #555;
      font-size: 14px;
    }

    /* ---------------- RESPONSIVE ---------------- */
    @media (max-width: 600px) {
      h1 {
        font-size: 1.6rem;
      }
      .card {
        padding: 25px 15px;
      }
    }
  </style>
</head>
<body>

  <nav>
    <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
    <div>
      <button onclick="window.location.href='Index.php'">Home</button>
      <a href="OverallJobs.php?role=agent"><button>Jobs</button></a>
      <button onclick="window.location.href='Profile.php'">Profile</button>
    </div>
  </nav>

  <h1>Welcome to Agent Portal</h1>

  <div class="features">
    <div class="card">
      <div class="icon"><i class="ri-send-plane-line"></i></div>
      <h3>Apply for Job</h3>
      <p>Submit job applications on behalf of your candidates quickly and easily.</p></br>
      <a href="OverallJobs.php?role=agent"><button>Apply Now</button></a>
    </div>

    <div class="card">
      <div class="icon"><i class="ri-file-list-line"></i></div>
      <h3>Applications</h3>
      <p>View all submitted job applications and track their current status.</p></br>
      <a href="ApplicationPreview.php"><button>View Applications</button></a>
    </div>

    

    <div class="card">
      <div class="icon"><i class="ri-check-double-line"></i></div>
      <h3>Approval</h3>
      <p>Review and approve candidate applications awaiting your confirmation.</p></br>
      <a href="AgentApprovels.php"><button>Check Approvals</button></a>
    </div>

    
  </div>

</body>
</html>
