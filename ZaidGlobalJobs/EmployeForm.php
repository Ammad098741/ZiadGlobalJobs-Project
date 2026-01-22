<?php
include('DatabaseConct.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $position = $_POST["position"];
    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $dob = $_POST["dob"];
    $address = $_POST["address"];
    $education = $_POST["education"];
    $study_field = $_POST["study_field"];
    $experience = $_POST["experience"];
    $skills = $_POST["skills"];
    $cover_letter = $_POST["cover_letter"];
    $expected_salary = $_POST["expected_salary"];

     $file_name = $_FILES["profile_pic"]["name"];
    $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
    $temporary_path = $_FILES["profile_pic"]["tmp_name"];
    $permanent_path1 = "ApplicantProfilePic/dp_" . time() . "." . $file_extension;

    move_uploaded_file($temporary_path, $permanent_path1);

    // Resume upload
        $uploadDir = "Resumes/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $file_name = $_FILES["resume_path"]["name"];
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $temporary_path = $_FILES["resume_path"]["tmp_name"];

        if ($file_extension !== "pdf") {
            die("Only PDF files are allowed.");
        }

        $permanent_path = $uploadDir . "resume_" . time() . ".pdf";

        if (!move_uploaded_file($temporary_path, $permanent_path)) {
            die("Resume upload failed.");
        }

        /* STORE THIS STRING IN DATABASE */
        $resume_path = $permanent_path;

    // Insert Query
    $sql = "INSERT INTO job_applications 
            (position, full_name, email, phone, dob, address, education, study_field, experience, skills, resume_path, cover_letter, expected_salary,Profile_Pic)
            VALUES 
            ('$position', '$full_name', '$email', '$phone', '$dob', '$address', '$education', '$study_field', '$experience', '$skills', '$permanent_path', '$cover_letter', '$expected_salary','$permanent_path1')";

    if ($connection->query($sql) === TRUE) {
        echo "<script>alert('Application submitted successfully!'); window.location='JobFeed.php';</script>";
    } else {
        echo "Error: " . $connection->error;
    }
}
$role = isset($_GET['role']) ? $_GET['role'] : 'employee';
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apply for Job | Zaid Global Jobs</title>

<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #e8f9ff, #f7feff);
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

    .main-wrapper { display: flex; justify-content: center; padding: 40px 20px; }

    .form-box {
        width: 100%;
        max-width: 700px;
        background: white;
        padding: 35px 40px;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    h2 { text-align: center; color: #0066ff; }

    label { font-weight: 600; margin-top: 15px; display: block; }

    input, textarea, select {
        width: 100%;
        padding: 12px;
        margin-top: 7px;
        border-radius: 10px;
        border: 1px solid #ccc;
        font-size: 15px;
    }

    .row { display: flex; gap: 20px; flex-wrap: wrap; }

    .col { flex: 1 1 45%; }

    .btn-submit {
        width: 100%; margin-top: 25px; padding: 15px;
        background: linear-gradient(135deg, #007bff, #00bfff);
        border: none; color: white; font-size: 18px;
        border-radius: 12px; cursor: pointer;
    }

    .input1,.Phone{width: 75%;}

</style>
</head>

<body>

<nav>
    <img src="Logo maker project-3.png">
    <div>
        <button onclick="location.href='Index.php'">Home</button>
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

<div class="main-wrapper">
<div class="form-box">

<h2>Job Application Form</h2>

<form action="EmployeForm.php" method="POST" enctype="multipart/form-data">

    <!-- Job Applying For -->
  <input type="text" 
       name="position" 
       maxlength="50"
       oninput="this.value=this.value.replace(/[^A-Za-z ]/g,'');"
       pattern="[A-Za-z ]{2,50}"
       title="Only letters allowed. No numbers."
       required placeholder = "e.g Softwere Engineer">


    <!-- Personal Info -->
    <div class="row">
        <div class="col">
            <label>Full Name</label>
            <input type="text" 
                   class="input1"
                   name="full_name" 
                   maxlength="40"
                   pattern="[A-Za-z ]{3,40}"
                   title="Only letters allowed. No numbers."
                   oninput="this.value=this.value.replace(/[^A-Za-z ]/g,'');"
                   required>
        </div>

        <div class="col">
            <label>Email Address</label>
            <input type="email" name="email" maxlength="60" required>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <label>Phone Number</label>
            <input type="text"
                   class="Phone"  
                   name="phone"
                   maxlength="15"
                   pattern="[0-9]{10,15}"
                   title="Only numbers allowed (10–15 digits)"
                   oninput="this.value=this.value.replace(/[^0-9]/g,'');"
                   required>
        </div>

        <div class="col">
            <label>Date of Birth</label>
            <input type="date" name="dob" required>
        </div>
    </div>

    <!-- Address -->
    <label>Address</label>
    <textarea name="address" maxlength="120" required></textarea>

    <!-- Education -->
    <label>Highest Education</label>
    <select name="education" required>
        <option value="">Select</option>
        <option value="Matric / O-Level">Matric / O-Level</option>
        <option value="Intermediate / A-Level">Intermediate / A-Level</option>
        <option value="Bachelors Degree">Bachelor Degree</option>
        <option value="Master Degree">Master Degree</option>
        <option value="PhD / Doctorate">PhD / Doctorate</option>
    </select>

    <label>Field of Study</label>
    <input type="text" 
           name="study_field" 
           maxlength="40"
           oninput="this.value=this.value.replace(/[^A-Za-z ]/g,'');"
           placeholder="e.g. Computer Science">

    <!-- Experience -->
    <label>Work Experience</label>
    <textarea name="experience" maxlength="500" required></textarea>

    <label for="img" class="label">Profile Picture:</label>
      <input type="file" accept="image/png, image/jpeg, image/jpg, image/webp" required class="Image"
        name="profile_pic" />


    <!-- Skills -->
    <label>Skills</label>
    <textarea name="skills" maxlength="300" required></textarea>

    <!-- Resume Upload -->
    <label>Upload Resume (PDF / DOC)</label>
    <input type="file" name="resume_path" accept=".pdf,.doc,.docx" required>

    <!-- Cover Letter -->
    <label>Cover Letter (optional)</label>
    <textarea name="cover_letter" maxlength="500"></textarea>

    <!-- Expected Salary -->
    <label>Expected Salary (PKR)</label>
    <input type="text"
           name="expected_salary"
           maxlength="7"
           oninput="this.value=this.value.replace(/[^0-9]/g,'');"
           placeholder="e.g. 60000">

    
    <!-- Submit -->
    <button type="submit" class="btn-submit">Submit Application</button>

</form>

</div>
</div>

</body>
</html>
