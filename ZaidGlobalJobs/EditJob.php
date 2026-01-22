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
   CHECK JOB ID
================================ */
if (!isset($_GET['job_id'])) {
    die("Job ID missing.");
}

$job_id = $_GET['job_id'];

/* ===============================
   FETCH JOB (OWNER ONLY)
================================ */
$query = "SELECT * FROM jobpostings WHERE JobID = ? AND UserID = ?";
$stmt  = $connection->prepare($query);
$stmt->bind_param("ii", $job_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ You are not allowed to edit this job.");
}

$job = $result->fetch_assoc();

/* ===============================
   UPDATE JOB (OWNER ONLY)
================================ */
if (isset($_POST['update_job'])) {

    $CompanyName         = $_POST["CompanyName"];
    $JobTitle            = $_POST["JobTitle"];
    $Description         = $_POST["Description"];
    $DateOfPosting       = $_POST["DateOfPosting"];
    $NumberOfVacancies   = $_POST["NumberOfVacancies"];
    $RequiredSkills      = $_POST["RequiredSkills"];
    $SalaryRange         = $_POST["SalaryRange"];
    $JobLocation         = $_POST["JobLocation"];
    $JobType             = $_POST["JobType"];
    $ApplicationDeadline = $_POST["ApplicationDeadline"];

    /* ---------- IMAGE UPLOAD ---------- */
    if (!empty($_FILES['ReferenceImage']['name'])) {
        $image_name = time() . "_" . $_FILES['ReferenceImage']['name'];
        $tmp = $_FILES['ReferenceImage']['tmp_name'];
        $path = "uploads/" . $image_name;
        move_uploaded_file($tmp, $path);

        $image_sql = ", ReferenceImage=?";
    } else {
        $image_sql = "";
    }

    /* ---------- UPDATE QUERY ---------- */
    if ($image_sql) {
        $update = "UPDATE jobpostings SET
            CompanyName=?,
            JobTitle=?,
            Description=?,
            DateOfPosting=?,
            NumberOfVacancies=?,
            RequiredSkills=?,
            SalaryRange=?,
            JobLocation=?,
            JobType=?,
            ApplicationDeadline=?
            $image_sql
            WHERE JobID=? AND UserID=?";

        $stmt = $connection->prepare($update);
        $stmt->bind_param(
            "ssssisssssisii",
            $CompanyName,
            $JobTitle,
            $Description,
            $DateOfPosting,
            $NumberOfVacancies,
            $RequiredSkills,
            $SalaryRange,
            $JobLocation,
            $JobType,
            $ApplicationDeadline,
            $image_name,
            $job_id,
            $user_id
        );
    } else {
        $update = "UPDATE jobpostings SET
            CompanyName=?,
            JobTitle=?,
            Description=?,
            DateOfPosting=?,
            NumberOfVacancies=?,
            RequiredSkills=?,
            SalaryRange=?,
            JobLocation=?,
            JobType=?,
            ApplicationDeadline=?
            WHERE JobID=? AND UserID=?";

        $stmt = $connection->prepare($update);
        $stmt->bind_param(
            "ssssisssssii",
            $CompanyName,
            $JobTitle,
            $Description,
            $DateOfPosting,
            $NumberOfVacancies,
            $RequiredSkills,
            $SalaryRange,
            $JobLocation,
            $JobType,
            $ApplicationDeadline,
            $job_id,
            $user_id
        );
    }

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Job Updated Successfully');
                window.location='JobPortal.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('❌ Update Failed');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Job | Zaid Global Jobs</title>

  <style>
    body {
      font-family: Poppins, sans-serif;
      background: linear-gradient(135deg, #e8f9ff, #f7feff);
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
    }

    nav img {
      height: 45px;
      background: white;
      border-radius: 10px;
      padding: 5px;
    }

    .form-container {
      display: flex;
      justify-content: center;
      padding: 40px 15px;
    }

    form {
      background: white;
      padding: 30px;
      border-radius: 20px;
      width: 500px;
      max-width: 95%;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #007bff;
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      margin-top: 10px;
      display: block;
    }

    input, textarea, select {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border-radius: 10px;
      border: 1px solid #ccc;
    }

    button {
      width: 100%;
      margin-top: 20px;
      background: linear-gradient(90deg, #007bff, #00c3ff);
      color: white;
      border: none;
      padding: 14px;
      font-weight: bold;
      border-radius: 12px;
      cursor: pointer;
    }

    button:hover {
      transform: scale(1.03);
    }
  </style>
</head>

<body>

<nav>
  <img src="Logo maker project-3.png" />
</nav>

<div class="form-container">

<form method="post" enctype="multipart/form-data">
  <h2>Edit Job Details</h2>

  <input type="hidden" name="JobID" value="<?php echo $job['JobID']; ?>">

  <label>🏢 Company Name:</label>
  <input type="text" name="CompanyName" value="<?php echo htmlspecialchars($job['CompanyName']); ?>" required>

  <label>💼 Job Title:</label>
  <input type="text" name="JobTitle" value="<?php echo htmlspecialchars($job['JobTitle']); ?>" required>

  <label>📜 Description:</label>
  <textarea name="Description"><?php echo htmlspecialchars($job['Description']); ?></textarea>

  <label>🕒 Date of Posting:</label>
  <input type="date" name="DateOfPosting" value="<?php echo $job['DateOfPosting']; ?>" required>

  <label>👥 Number of Vacancies:</label>
  <input type="number" name="NumberOfVacancies" value="<?php echo $job['NumberOfVacancies']; ?>" required>

  <label>🧠 Required Skills:</label>
  <textarea name="RequiredSkills"><?php echo htmlspecialchars($job['RequiredSkills']); ?></textarea>

  <label>💰 Salary Range</label>
  <input type="text" name="SalaryRange" value="<?php echo htmlspecialchars($job['SalaryRange']); ?>">

  <label>Job Location</label>
  <input type="text" name="JobLocation" value="<?php echo htmlspecialchars($job['JobLocation']); ?>" required>

  <label>Job Type</label>
  <select name="📍 JobType">
    <option value="Full-Time" <?php if($job['JobType']=='Full-Time') echo 'selected'; ?>>Full-Time</option>
    <option value="Part-Time" <?php if($job['JobType']=='Part-Time') echo 'selected'; ?>>Part-Time</option>
    <option value="Remote" <?php if($job['JobType']=='Remote') echo 'selected'; ?>>Remote</option>
    <option value="Internship" <?php if($job['JobType']=='Internship') echo 'selected'; ?>>Internship</option>
    <option value="Contract" <?php if($job['JobType']=='Contract') echo 'selected'; ?>>Contract</option>
  </select>

  <label>Company Image (Optional)</label>
  <input type="file" name="ReferenceImage">

  <label>📅 Application Deadline</label>
  <input type="date" name="ApplicationDeadline" value="<?php echo $job['ApplicationDeadline']; ?>" required>

  <!-- ✅ Important: this button controls update -->
  <button type="submit" name="update_job">Update Job</button>
</form>

</div>
</body>
</html>
