<?php
session_start();
include "DatabaseConct.php";

/* ===============================
   CHECK LOGIN
================================ */
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    die("Unauthorized access.");
}

/* ===============================
   GET JOB ID
================================ */
$job_id = $_GET['job_id'] ?? null;

if (!$job_id) {
    die("Job ID missing.");
}

/* ===============================
   FETCH JOB (ONLY OWNER CAN ACCESS)
================================ */
$query = "SELECT * FROM jobpostings WHERE JobID = ? AND UserID = ?";
$stmt  = $connection->prepare($query);
$stmt->bind_param("ii", $job_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ You are not allowed to access this job.");
}

$job = $result->fetch_assoc();

/* ===============================
   DELETE JOB (ONLY OWNER)
================================ */
if (isset($_POST['delete_job'])) {

    $deleteQuery = "DELETE FROM jobpostings WHERE JobID = ? AND UserID = ?";
    $stmt = $connection->prepare($deleteQuery);
    $stmt->bind_param("ii", $job_id, $user_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Job Deleted Successfully');
                window.location='JobPortal.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('❌ Failed to delete job');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Confirm Delete Job | Zaid Global Jobs</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body {
      font-family: Poppins, sans-serif;
      background: linear-gradient(135deg,#e8f9ff,#f7feff);
      margin:0;padding:0;
    }
    nav {
      width:100%;
      background:linear-gradient(90deg,#0066ff,#00c6ff);
      color:white;
      display:flex;align-items:center;gap:15px;
      padding:12px 24px;
      box-shadow:0 3px 15px rgba(0,0,0,0.1);
    }
    nav img{height:45px;background:white;padding:5px;border-radius:10px;}
    .container{display:flex;justify-content:center;padding:40px 15px;}
    form.card{
      background:#fff;padding:28px;border-radius:16px;
      width:640px;max-width:95%;box-shadow:0 10px 30px rgba(0,0,0,0.08);
    }
    h2{color:#d9534f;margin:0 0 12px 0;text-align:center;}
    label{display:block;font-weight:600;margin-top:12px;color:#333;}
    input[type="text"], input[type="date"], input[type="number"], textarea {
      width:100%;padding:10px;border-radius:10px;border:1px solid #ddd;
      margin-top:6px;background:#f8f9fb;color:#333;
    }
    textarea{min-height:90px;resize:vertical;}
    .img-preview{width:100%;max-height:240px;object-fit:cover;border-radius:10px;margin-top:8px;border:1px solid #eee;}
    .actions{display:flex;gap:12px;margin-top:18px;}
    .btn{
      flex:1;padding:12px;border-radius:10px;border:none;font-weight:600;cursor:pointer;
    }
    .btn-delete{background:#ff4d4f;color:#fff;}
    .btn-cancel{background:#f1f1f1;color:#333;border:1px solid #ddd;}
    @media(max-width:520px){ form.card{padding:18px} }
  </style>
</head>
<body>
  <nav>
    <img src="Logo maker project-3.png" alt="Logo">
    <div style="font-weight:700">Zaid Global Jobs — Confirm Delete</div>
  </nav>

  <div class="container">
    <form method="post" class="card" onsubmit="return confirm('Are you sure you want to delete this job? This action cannot be undone.');">
      <h2>Confirm Delete — Job ID #<?php echo htmlspecialchars($job['JobID']); ?></h2>

      <label>Company Name</label>
      <input type="text" value="<?php echo htmlspecialchars($job['CompanyName']); ?>" readonly>

      <label>Job Title</label>
      <input type="text" value="<?php echo htmlspecialchars($job['JobTitle']); ?>" readonly>

      <label>Description</label>
      <textarea readonly><?php echo htmlspecialchars($job['Description']); ?></textarea>

      <label>Date of Posting</label>
      <input type="text" value="<?php echo htmlspecialchars($job['DateOfPosting']); ?>" readonly>

      <label>Vacancies</label>
      <input type="number" value="<?php echo htmlspecialchars($job['NumberOfVacancies']); ?>" readonly>

      <label>Required Skills</label>
      <textarea readonly><?php echo htmlspecialchars($job['RequiredSkills']); ?></textarea>

      <label>Salary Range</label>
      <input type="text" value="<?php echo htmlspecialchars($job['SalaryRange']); ?>" readonly>

      <label>Job Location</label>
      <input type="text" value="<?php echo htmlspecialchars($job['JobLocation']); ?>" readonly>

      <label>Job Type</label>
      <input type="text" value="<?php echo htmlspecialchars($job['JobType']); ?>" readonly>

      <label>Application Deadline</label>
      <input type="text" value="<?php echo htmlspecialchars($job['ApplicationDeadline']); ?>" readonly>

      <?php if (!empty($job['ReferenceImage'])): ?>
        <label>Reference Image</label>
        <img src="<?php echo 'uploads/' . htmlspecialchars($job['ReferenceImage']); ?>" alt="Job Image" class="img-preview">
      <?php endif; ?>

      <div class="actions">
        <button type="submit" name="delete_job" class="btn btn-delete">Delete Job</button>
        <button type="button" class="btn btn-cancel" onclick="window.location.href='JobPortal.php'">Cancel</button>
      </div>
    </form>
  </div>
</body>
</html>
