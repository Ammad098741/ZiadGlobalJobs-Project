<?php
include('DatabaseConct.php');

// Fetch all users
$sqlUsers = "SELECT * FROM user ORDER BY UserID DESC";
$resultUsers = mysqli_query($connection, $sqlUsers);

// Fetch total users count
$sqlCount = "SELECT COUNT(*) AS total_users FROM user";
$resultCount = mysqli_query($connection, $sqlCount);

if ($resultCount) {
    $rowCount = mysqli_fetch_assoc($resultCount);
    $userCount = $rowCount['total_users'];
} else {
    $userCount = 0;
}

// Map user types to CSS classes (for badges)
$userTypeMap = [
    'Admin'      => 'admin',
    'Agent'      => 'agent',
    'Company'    => 'company',
    'Employee'   => 'employee',
    'Job Owner'  => 'jobowner',
    'Applicant'  => 'applicant'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Total Users | Zaid Global Jobs</title>

<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<style>
body{
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg,#e8f9ff,#f7feff);
    margin:0;
}

/* Title */
.page-title{
    text-align:center;
    margin:30px 0;
    color:#0066ff;
}

/* Grid */
.user-container{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
    gap:25px;
    padding:30px;
}

/* Card */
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

/* Header */
.user-header{
    display:flex;
    align-items:center;
    gap:15px;
}

/* Profile Image */
.profile-img{
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #0066ff;
}

/* Name + Badge container */
.user-header div{
    display:flex;
    flex-direction:column;
    justify-content:center;
}

/* Name */
.user-card h3{
    margin:0;
    color:#222;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
    max-width:170px;
}

/* Badge */
.badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    margin-top:6px;
    min-width:95px;
    height:28px;
    border-radius:50px;
    font-size:12px;
    font-weight:600;
    text-transform:capitalize;
}

/* Badge Colors */
.admin { background:#ffe3e3; color:#c0392b; }
.agent { background:#e3f0ff; color:#0066ff; }
.company { background:#e6ffef; color:#27ae60; }
.employee { background:#f1f1f1; color:#555; }
.jobowner { background:#fff0e6; color:#e67e22; }
.applicant { background:#f0f5ff; color:#2980b9; }

/* Text */
.user-card p{
    margin:6px 0;
    color:#555;
    font-size:14px;
}
.user-card i{
    margin-right:6px;
    color:#0066ff;
}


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
      transition: 0.3s ease;
    }

    nav button:hover {
      background: white;
      color: #007aff;
    }
</style>
</head>

<body>

        <nav>
        <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
        <div>
            <button onclick="window.location.href='Index.php'">Home</button>
            <button onclick="window.location.href='AdminPortal.php'">Portal</button>
        </div>
        </nav>

<h2 class="page-title">Total Registered Users: <?= $userCount ?></h2>

<div class="user-container">
<?php while($row = mysqli_fetch_assoc($resultUsers)): ?>
    <?php
        // Normalize user type for CSS class using map
        $userTypeClass = isset($userTypeMap[$row['UserType']]) ? $userTypeMap[$row['UserType']] : 'employee';
    ?>
    <div class="user-card">
        <div class="user-header">
            <img class="profile-img"
                 src="<?= !empty($row['ProfilePicture']) ? $row['ProfilePicture'] : 'default.png' ?>">
            <div>
                <h3><?= htmlspecialchars($row['Name']) ?></h3>
                <span class="badge <?= $userTypeClass ?>">
                    <?= htmlspecialchars($row['UserType']) ?>
                </span>
            </div>
        </div>
        <p><i class="ri-mail-line"></i><?= htmlspecialchars($row['Email']) ?></p>
        <p><i class="ri-phone-line"></i><?= htmlspecialchars($row['Phone']) ?></p>
        <p><i class="ri-user-line"></i><?= htmlspecialchars($row['Gender']) ?></p>
        <p><i class="ri-id-card-line"></i><?= htmlspecialchars($row['CNIC']) ?></p>
        <p><i class="ri-map-pin-line"></i><?= htmlspecialchars($row['Address']) ?></p>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>
