<?php
session_start();

if (!isset($_SESSION['logged_in']) || 
   ($_SESSION['user_type'] !== 'Company' && $_SESSION['user_type'] !== 'JobOwner')) {
    header("Location: Login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Zaid Global Jobs | Job Portal</title>

  <style>
    /* ---------------- GLOBAL STYLES ---------------- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: linear-gradient(to bottom right, #e0f7fa, #ffffff);
      color: #333;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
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
      position: sticky;
      top: 0;
      z-index: 100;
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

    /* ---------------- MAIN HEADING ---------------- */
    .page-header {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      background: linear-gradient(90deg, #007bff, #00c3ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin: 40px 0 20px;
    }

    /* ---------------- FEATURES SECTION ---------------- */
    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      width: 90%;
      max-width: 1000px;
      padding: 20px;
    }

    .card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      padding: 25px 20px;
      text-align: center;
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .icon button {
      font-size: 24px;
      background: linear-gradient(90deg, #007bff, #00c3ff);
      color: white;
      border: none;
      border-radius: 50%;
      padding: 15px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .icon button:hover {
      background: linear-gradient(90deg, #0066cc, #00aaff);
      transform: scale(1.1);
    }

    .card h3 {
      margin-top: 15px;
      font-size: 1.2rem;
      color: #173b61;
    }

    .card p {
      margin-top: 8px;
      font-size: 0.95rem;
      color: #555;
    }

    /* ---------------- RESPONSIVE ---------------- */
    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        gap: 10px;
      }

      .features {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <nav>
    <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
    <div>
      <button onclick="window.location.href='Index.php'">Home</button>
      <button onclick="window.location.href='JobFeed.php'">Jobs</button>
      <button onclick="window.location.href='Profile.php'">Profile</button>
    </div>
  </nav>

  <h1 class="page-header">Welcome to ZiaD Global Jobs Portal</h1>

  <div class="features">
    <div class="card">
      <div class="icon">
        <a href="JobPostingForm.php"><button onclick="goTo('PostJob')">➕</button></a>
      </div>
      <h3>Post New Job</h3>
      <p>Publish a new job posting to attract candidates.</p>
    </div>

    <div class="card">
      <div class="icon"><button onclick="window.location.href='Jobsearch.php?action=update'">✏️</button></div>
      <h3>Edit Job</h3>
      <p>Modify your existing job postings easily.</p>
    </div>

    <div class="card">
      <div class="icon"><button onclick="window.location.href='Jobsearch.php?action=delete'">❌</button></div>
      <h3>Delete Job</h3>
      <p>Remove jobs that are expired or no longer needed.</p>
    </div>

    <div class="card">
      <div class="icon"><a href="JobFeed.php?role=company"><button>📋</button></a></div>
      <h3>Job Feed</h3>
      <p>Explore all available job opportunities displayed in cards.</p>
    </div>
  </div>

  <script>
    function goTo(page) {
      window.location.href = page + ".php";
    }
  </script>
</body>
</html>
