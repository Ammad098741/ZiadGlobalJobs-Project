<?php
include('DatabaseConct.php');

/* =========================
   FETCH APPLICATIONS
========================= */
$sqlUsers = "SELECT * FROM job_applications Where status='Processed' ORDER BY applied_at DESC";
$resultUsers = mysqli_query($connection, $sqlUsers);

/* =========================
   COUNT APPLICATIONS
========================= */
$sqlCount = "SELECT COUNT(status) AS Total_Applications FROM job_applications Where status='Processed'";
$resultCount = mysqli_query($connection, $sqlCount);

$userCount = 0;
if ($resultCount) {
    $rowCount = mysqli_fetch_assoc($resultCount);
    $userCount = $rowCount['Total_Applications'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Job Applications | Zaid Global Jobs</title>

<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<style>
body{
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg,#e8f9ff,#f7feff);
    margin:0;
}

/* NAV */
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
}
nav button:hover {
    background: white;
    color: #007aff;
}

/* TITLE */
.page-title{
    text-align:center;
    margin:30px 0;
    color:#0066ff;
}

/* GRID */
.user-container{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(330px,1fr));
    gap:25px;
    padding:30px;
}

/* CARD */
.user-card{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
    transition:.3s;
}
.user-card:hover{
    transform:translateY(-6px);
}

/* HEADER */
.user-header{
    display:flex;
    align-items:center;
    gap:15px;
}
.profile-img{
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #0066ff;
}

/* NAME */
.user-card h3{
    margin:0;
    color:#222;
}

/* BADGE */
.badge{
    margin-top:6px;
    display:inline-block;
    background:#f0f5ff;
    color:#2980b9;
    padding:4px 14px;
    border-radius:50px;
    font-size:12px;
    font-weight:600;
}

/* TEXT */
.user-card p{
    margin:6px 0;
    color:#555;
    font-size:14px;
}
.user-card i{
    margin-right:6px;
    color:#0066ff;
}

/* PDF */
.resume-frame{
    width:100%;
    height:420px;
    border:none;
    border-radius:12px;
    margin-top:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}
</style>
</head>

<body>

<nav>
    <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo">
    <div>
        <button onclick="location.href='Index.php'">Home</button>
        <button onclick="location.href='AdminPortal.php'">Portal</button>
    </div>
</nav>

<h2 class="page-title">Total Job Applications: <?= $userCount ?></h2>

<div class="user-container">
<?php while($row = mysqli_fetch_assoc($resultUsers)): ?>
    <div class="user-card">

        <!-- HEADER -->
        <div class="user-header">
            <img class="profile-img"  src="<?= !empty($row['Profile_Pic']) ? $row['Profile_Pic'] : 'default.png' ?>">
            <div>
                <h3><?= htmlspecialchars($row['full_name']) ?></h3>
                <span class="badge">Applicant</span>
            </div>
        </div>

        <!-- DETAILS -->
        <p><i class="ri-mail-line"></i><?= htmlspecialchars($row['email']) ?></p>
        <p><i class="ri-phone-line"></i><?= htmlspecialchars($row['phone']) ?></p>
        <p><i class="ri-calendar-line"></i>DOB: <?= htmlspecialchars($row['dob']) ?></p>
        <p><i class="ri-map-pin-line"></i><?= htmlspecialchars($row['address']) ?></p>

        <p><i class="ri-graduation-cap-line"></i><?= htmlspecialchars($row['education']) ?></p>
        <p><i class="ri-book-open-line"></i><?= htmlspecialchars($row['study_field']) ?></p>

        <p><i class="ri-briefcase-line"></i><?= nl2br(htmlspecialchars($row['experience'])) ?></p>
        <p><i class="ri-tools-line"></i><?= nl2br(htmlspecialchars($row['skills'])) ?></p>

        <p><i class="ri-money-dollar-circle-line"></i>Expected Salary: <?= htmlspecialchars($row['expected_salary']) ?></p>
        <p><i class="ri-time-line"></i>Applied: <?= htmlspecialchars($row['applied_at']) ?></p>

        <!-- PDF RESUME -->
        <?php if (!empty($row['resume_path'])): ?>
            <?php if (!empty($row['resume_path'])): ?>
                <iframe 
                    class="resume-frame"
                    src="<?= htmlspecialchars($row['resume_path']) ?>">
                </iframe>
<?php endif; ?>

        <?php endif; ?>

    </div>
<?php endwhile; ?>
</div>

</body>
</html>
