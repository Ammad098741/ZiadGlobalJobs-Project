<?php
include('DatabaseConct.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $CompanyName         = $_POST["CompanyName"] ?? '';
    $JobTitle            = $_POST["JobTitle"] ?? '';
    $Description         = $_POST["Description"] ?? '';
    $DateOfPosting       = $_POST["DateOfPosting"] ?? '';
    $NumberOfVacancies   = $_POST["NumberOfVacancies"] ?? '';
    $RequiredSkills      = $_POST["RequiredSkills"] ?? '';
    $SalaryRange         = $_POST["SalaryRange"] ?? '';
    $JobLocation         = $_POST["JobLocation"] ?? '';
    $JobType             = $_POST["JobType"] ?? '';
    $ApplicationDeadline = $_POST["ApplicationDeadline"] ?? '';
    $userID              = $_POST["CompanyID"] ?? '';

    // ✅ FILE UPLOAD SAFE HANDLING
    if (isset($_FILES["ReferenceImage"]) && $_FILES["ReferenceImage"]["error"] == 0) {
        $file_name       = $_FILES["ReferenceImage"]["name"];
        $file_extension  = pathinfo($file_name, PATHINFO_EXTENSION);
        $temporary_path  = $_FILES["ReferenceImage"]["tmp_name"];
        $permanent_path  = "ProfilePic/job_" . time() . "." . $file_extension;

        move_uploaded_file($temporary_path, $permanent_path);
    } else {
        $permanent_path = "";  // If no image uploaded
    }

    // ✅ INSERT QUERY
    $sql = "INSERT INTO jobpostings 
        (CompanyName, JobTitle, Description, DateOfPosting, NumberOfVacancies, RequiredSkills, SalaryRange,JobLocation, JobType, ReferenceImage, ApplicationDeadline,UserID)
        VALUES 
        ('$CompanyName','$JobTitle','$Description','$DateOfPosting','$NumberOfVacancies','$RequiredSkills','$SalaryRange','$JobLocation','$JobType','$permanent_path','$ApplicationDeadline','$userID')";

    if ($connection->query($sql)) {
        echo "<script>alert('Record inserted successfully!');</script>";
    } else {
        echo "Database Error: " . $connection->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post a Job | Zaid Global Jobs</title>
  <style>
    /* ----------- GLOBAL THEME (ZaidGlobalJobs Style) ----------- */
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #e8f9ff, #f7feff);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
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
      width: auto;
      border-radius: 10px;
      background: white;
      padding: 5px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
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

    .form-container {
      flex-grow: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    form {
      background: #fff;
      padding: 30px 40px;
      border-radius: 20px;
      box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.1);
      width: 450px;
      max-width: 90%;
    }

    form h2 {
      text-align: center;
      color: #007bff;
      margin-bottom: 25px;
    }

    label {
      font-weight: 500;
      color: #333;
      display: block;
      margin-top: 12px;
    }

    input, textarea, select {
      width: 100%;
      padding: 10px 12px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 15px;
      transition: border 0.3s ease, box-shadow 0.3s ease;
    }

    input:focus, textarea:focus, select:focus {
      border-color: #00aaff;
      box-shadow: 0 0 8px rgba(0, 170, 255, 0.3);
      outline: none;
    }

    button[type="submit"] {
      width: 100%;
      background: linear-gradient(90deg, #007bff, #00c3ff);
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-size: 16px;
      font-weight: 600;
      margin-top: 20px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button[type="submit"]:hover {
      background: linear-gradient(90deg, #0066cc, #00aaff);
      transform: scale(1.05);
    }

  </style>
</head>

<body>
  <nav>
    <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
    <div>
      <button onclick="window.location.href='Index.php'">Home</button>
      <button onclick="window.location.href='JobPortal.php'">Portal</button>
      <button onclick="window.location.href='Profile.php'">Profile</button>
    </div>
  </nav>

  <div class="form-container">
    <form action="JobPostingForm.php" method="post" enctype="multipart/form-data">
      <h2>Post a New Job</h2>

      <!-- Company ID / Name -->
      <label for="CompanyName">🏢 Company Name:</label>
      <input type="text" id="CompanyName" name="CompanyName" required 
             pattern="[A-Za-z0-9\s]{3,30}" 
             placeholder="e.g. Zaid Global Pvt Ltd">
      
      <label for="CompanyID"> Comapny ID </label>
      <input type="number" name="CompanyID" Required placeholder="e.g 1" pattern="[0]">   
      <!-- Job Title -->
      <label for="JobTitle">💼 Job Title:</label>
      <input type="text" id="JobTitle" name="JobTitle" maxlength="50" required 
             placeholder="e.g. Software Engineer">

      <!-- Description -->
      <label for="Description">📜 Description:</label>
      <textarea id="Description" name="Description" rows="4" maxlength="500"
                placeholder="Describe job responsibilities..." required></textarea>

      <!-- Date of Posting -->
      <label for="DateOfPosting">🕒 Date of Posting:</label>
      <input type="date" id="DateOfPosting" name="DateOfPosting" required>

      <!-- Number of Vacancies -->
      <label for="Vacancies">👥 Number of Vacancies:</label>
      <input type="number" id="NumberOfVacancies" name="NumberOfVacancies" min="1" max="1000" required placeholder="e.g. 5">

      <!-- Required Skills -->
      <label for="RequiredSkills">🧠 Required Skills:</label>
      <textarea id="RequiredSkills" name="RequiredSkills" rows="3" maxlength="200"
                placeholder="e.g. JavaScript, PHP, SQL..." required></textarea>

      <!-- Salary Range -->
      <label for="Salary">💰 Salary Range (Optional):</label>
      <input type="text" id="SalaryRange" name="SalaryRange" 
             pattern="^[0-9,\-\sA-Za-z]+$"
             placeholder="e.g. 80,000 - 120,000 PKR">

      <!-- Job Location -->
      <label for="JobLocation">📍 Job Location:</label>
      <input type="text" id="JobLocation" name="JobLocation" required
             placeholder="e.g. Islamabad, Pakistan">

      <!-- Job Type -->
      <label for="JobType">⏳ Job Type:</label>
      <select id="JobType" name="JobType" required>
        <option value="">Select Job Type</option>
        <option value="Full-Time">Full-Time</option>
        <option value="Part-Time">Part-Time</option>
        <option value="Remote">Remote</option>
        <option value="Internship">Internship</option>
        <option value="Contract">Contract</option>
      </select>

      <!-- Company Logo -->
      <label for="RefImage">📎 Upload Company Logo:</label>
      <input type="file" id="ReferenceImage" name="ReferenceImage" 
             accept="image/png, image/jpeg, image/jpg, image/webp">

      <!-- Application Deadline -->
      <label for="Deadline">📅 Application Deadline:</label>
      <input type="date" id="ApplicationDeadline" name="ApplicationDeadline" required>

      <!-- Submit -->
      <button type="submit">Submit Job Posting</button>
    </form>
  </div>
</body>
</html>
