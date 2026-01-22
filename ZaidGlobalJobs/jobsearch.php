<?php
session_start();

// Store action in session only when provided
if (isset($_GET['action'])) {
    $_SESSION['job_action'] = $_GET['action'];
}

// Use stored action
$action = $_SESSION['job_action'] ?? '';
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Job | Zaid Global Jobs</title>

  <style>
    /* -------- Global Zaid Theme -------- */
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #e8f9ff, #f7feff);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* -------- Navbar -------- */
    nav {
      width: 100%;
      background: linear-gradient(90deg, #0066ff, #00c6ff);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 30px;
      box-shadow: 0 3px 15px rgba(0, 0, 0, 0.15);
    }

    nav img {
      height: 45px;
      background: white;
      padding: 5px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    nav button {
      background: transparent;
      border: 2px solid rgba(255, 255, 255, 0.7);
      color: white;
      padding: 8px 18px;
      border-radius: 30px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-left: 10px;
    }

    nav button:hover {
      background: white;
      color: #0066ff;
      transform: translateY(-2px);
    }

    /* -------- Page Layout -------- */
    .container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    .card {
      background: white;
      width: 100%;
      max-width: 450px;
      border-radius: 20px;
      padding: 30px 35px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
      text-align: center;
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    h2 {
      color: #007bff;
      margin-bottom: 10px;
    }

    p {
      font-size: 14px;
      color: #666;
      margin-bottom: 25px;
    }

    label {
      display: block;
      text-align: left;
      font-weight: 600;
      margin-bottom: 8px;
      color: #333;
    }

    input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1px solid #ccc;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    input:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15);
      outline: none;
    }

   /* Professional Button Styles */
.action-btn {
  margin-top: 20px;
  width: 100%;
  padding: 14px;
  border-radius: 14px;
  font-size: 16px;
  font-weight: 600;
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

/* Edit button */
.edit-btn {
  background: linear-gradient(135deg, #007bff, #00c6ff);
  color: white;
  box-shadow: 0 6px 18px rgba(0, 123, 255, 0.35);
}

.edit-btn:hover {
  transform: translateY(-3px) scale(1.01);
  box-shadow: 0 12px 30px rgba(0, 123, 255, 0.5);
}

/* Delete button */
.delete-btn {
  background: linear-gradient(135deg, #ff4b4b, #ff0000);
  color: white;
  box-shadow: 0 6px 18px rgba(255, 0, 0, 0.35);
}

.delete-btn:hover {
  transform: translateY(-3px) scale(1.01);
  box-shadow: 0 12px 30px rgba(255, 0, 0, 0.5);
}

/* Button click effect */
.action-btn:active {
  transform: scale(0.98);
}


    .note {
      font-size: 13px;
      color: #777;
      margin-top: 15px;
    }

  </style>
</head>

<body>

<!-- Navbar -->
<nav>
  <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
  <div>
    <button onclick="window.location.href='Index.php'">Home</button>
    <button onclick="window.location.href='JobPortal.php'">Portal</button>
    <button onclick="window.location.href='Profile.php'">Profile</button>
  </div>
</nav>

<!-- Main Content -->
<div class="container">
  <div class="card">
    <h2>Search Job</h2>
    <p>Enter your Job ID to find job details.</p>

    <form onsubmit="return false;">
      <label for="jobid">Job ID</label>
      <input type="number" id="jobid" placeholder="e.g. 101" required>

      <?php if ($action === 'delete'): ?>
        <button type="button"
                onclick="goNext('DeleteJob.php')"
                class="action-btn delete-btn">
          🗑 Delete Job
        </button>
      <?php else: ?>
        <button type="button"
                onclick="goNext('EditJob.php')"
                class="action-btn edit-btn">
          ✏ Update Job
        </button>
      <?php endif; ?>
    </form>

    <div class="note">
      Please enter a valid Job ID to continue.
    </div>
  </div>
</div>

<script>
function goNext(page) {
    const jobId = document.getElementById('jobid').value;

    if (!jobId) {
        alert('Please enter Job ID');
        return;
    }

    // IMPORTANT: use job_id consistently
    window.location.href = page + '?job_id=' + jobId;
}
</script>




    <div class="note">
      Please enter a valid Job ID to continue.
    </div>
  </div>
</div>

</body>
</html>
