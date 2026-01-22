<?php
session_start();
include('DatabaseConct.php');


$role = isset($_GET['role']) ? $_GET['role'] : 'company';

$user_id = $_SESSION["user_id"] ?? null;

if (!$user_id) {
    die("Unauthorized access. Please log in.");
}

$query = "SELECT * FROM jobpostings Where UserID = $user_id ORDER BY DateOfPosting DESC";
$result = $connection->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Jobs | Zaid Global Jobs</title>

  <style>
    body {
      font-family: Poppins, sans-serif;
      background: #f5fbff;
      margin: 0;
      padding: 0;
    }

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
      border-radius: 10px;
      background: white;
      padding: 5px;
    }

    nav button {
      background: transparent;
      border: 2px solid rgba(255,255,255,0.8);
      color: white;
      padding: 8px 15px;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 600;
    }

    nav button:hover {
      background: white;
      color: #007aff;
    }

    .page-title {
      padding: 20px;
      font-size: 26px;
      font-weight: 600;
      color: #0066cc;
    }

    .pro-search {
      max-width: 600px;
      margin: 0 20px 20px;
      position: relative;
    }

    .pro-search input {
      width: 100%;
      padding: 14px 20px;
      border-radius: 30px;
      border: 1px solid #ccc;
      font-size: 15px;
      outline: none;
    }

    #suggestionBox {
      position: absolute;
      top: 100%;
      width: 100%;
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      display: none;
      max-height: 260px;
      overflow-y: auto;
      z-index: 1000;
    }

    .suggestion-item {
      padding: 12px 20px;
      cursor: pointer;
      border-bottom: 1px solid #f0f0f0;
    }

    .suggestion-item:hover {
      background: #f5faff;
      color: #007bff;
    }

    .job-grid {
      padding: 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }

    .job-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      overflow: hidden;
      padding-bottom: 15px;
      transition: 0.3s ease;
    }

    .job-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .job-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: 0.3s ease;
    }

    .job-card:hover img {
      transform: scale(1.05);
    }

    .job-content {
      padding: 15px;
    }

    h3 {
      color: #007bff;
      margin-bottom: 5px;
    }

    .btn {
      margin-top: 10px;
      padding: 10px 16px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 20px;
      font-weight: 500;
      cursor: pointer;
    }
  </style>
</head>
<body>

<!-- NAVIGATION -->
<nav>
  <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />

  <div>
    <button onclick="window.location.href='Index.php'">Home</button>

    <?php if ($role === 'company'): ?>
        <!-- Normal navbar for Company -->
        <button onclick="window.location.href='JobPortal.php'">Portal</button>
        <button onclick="window.location.href='Profile.php'">Profile</button>

    <?php elseif ($role === 'employee'): ?>
        <!-- Modified navbar for Employee -->
        <button onclick="window.location.href='JobFeed.php?role=employee'">Jobs</button>
    <?php elseif ($role === 'agent'): ?>
        <!-- Modified navbar for Employee -->
        <button onclick="window.location.href='AgentPortal.php?role=agent'">Portal</button>
        <!-- No Profile button -->
    <?php endif; ?>

  </div>
</nav>
<h2 class="page-title">Explore Career Opportunities with Zaid Global Jobs</h2>

<!-- SEARCH BAR -->
<div class="pro-search">
  <input type="text" id="jobSearch" placeholder="Search job, company, or location..." autocomplete="off">
  <div id="suggestionBox"></div>
</div>

<!-- JOB GRID -->
<div class="job-grid" id="jobGrid">

<?php while($job = $result->fetch_assoc()) { ?>
  <div class="job-card">
    <img src="<?= $job['ReferenceImage'] ?: 'default-job.png' ?>">

    <div class="job-content">
      <h3><?= $job['JobTitle'] ?></h3>
      <p><b>Company:</b> <?= $job['CompanyName'] ?></p>
      <p><b>Location:</b> <?= $job['JobLocation'] ?></p>
      <p><b>Type:</b> <?= $job['JobType'] ?></p>
      <p><b>Salary:</b> <?= $job['SalaryRange'] ?: 'Not Disclosed' ?></p>
      
    <?php if ($role === 'company'): ?>
      <a href="EmployeForm.php?role=company"><button class="btn">Apply Now</button></a>
    <?php elseif ($role === 'agent'): ?>
        <a href="EmployeForm.php?role=agent"><button class="btn">Apply Now</button></a>
    <?php elseif ($role === 'employee'): ?>
        <a href="EmployeForm.php?role=employee"><button class="btn">Apply Now</button></a>
    <?php endif; ?>
    </div>
  </div>
<?php } ?>

</div>

<!-- JAVASCRIPT -->
<script>
const searchInput = document.getElementById("jobSearch");
const suggestionBox = document.getElementById("suggestionBox");

searchInput.addEventListener("input", function () {
  let query = this.value.trim();

  if(query.length === 0) {
    suggestionBox.style.display = "none";
    resetJobs();
    return;
  }

  fetch("live_search.php?q=" + query)
    .then(response => response.json())
    .then(data => {
      suggestionBox.innerHTML = "";

      if (data.length > 0) {
        suggestionBox.style.display = "block";
        data.forEach(job => {
          const div = document.createElement("div");
          div.className = "suggestion-item";
          div.textContent = job;

          div.onclick = function () {
            searchInput.value = job;
            suggestionBox.style.display = "none";
            filterJobs(job);
          };

          suggestionBox.appendChild(div);
        });
      }
    });

  filterJobs(query);
});

function filterJobs(keyword) {
  const jobs = document.querySelectorAll(".job-card");
  jobs.forEach(card => {
    const text = card.innerText.toLowerCase();
    if(text.includes(keyword.toLowerCase())) {
      card.style.display = "block";
      card.style.order = "-1";
    } else {
      card.style.display = "none";
    }
  });
}

function resetJobs() {
  const jobs = document.querySelectorAll(".job-card");
  jobs.forEach(card => {
    card.style.display = "block";
    card.style.order = "0";
  });
}
</script>

</body>
</html>
