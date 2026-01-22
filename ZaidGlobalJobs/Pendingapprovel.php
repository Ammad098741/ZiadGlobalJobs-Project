<?php
include('DatabaseConct.php');
include('navbar.php');
$sql = "SELECT * FROM job_applications ORDER BY applicant_id ASC";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Job Applications</title>

<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<style>


/* CARD GRID */
.card-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 20px;
}

/* CARD */
.card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* HEADER */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    margin: 0;
    color: #333;
}

.status {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-transform: capitalize;
}

.status.pending { background:#fff3cd; color:#856404; }
.status.processed { background:#d4edda; color:#155724; }
.status.rejected { background:#f8d7da; color:#721c24; }

/* INFO */
.card p {
    margin: 6px 0;
    font-size: 14px;
    color: #555;
}

.card i {
    color: #0066ff;
    margin-right: 6px;
}

/* RESUME */
iframe {
    width: 100%;
    height: 250px;
    border: none;
    border-radius: 10px;
    margin-top: 10px;
}

/* ACTION BUTTONS */
.action-buttons {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.btn {
    border: none;
    padding: 8px 18px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 20px;
    cursor: pointer;
    transition: 0.25s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-approve {
    background: #1f72a9;
    color: white;
}

.btn-approve:hover {
    background: #180860;
}

.btn-reject {
    background: #ffe6e6;
    color: #c0392b;
}

.btn-reject:hover {
    background: #c0392b;
    color: white;
}

.btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.page-title{
    text-align:center;
    margin:30px 0;
    color:#0066ff;
}
</style>
</head>

<body>

<h2 class="page-title">Pending Application</h2>

<div class="card-container">

<?php if ($result && $result->num_rows > 0): ?>
<?php while($row = $result->fetch_assoc()): ?>

<div class="card">

    <!-- HEADER -->
    <div class="card-header">
        <h3><?= htmlspecialchars($row['full_name']) ?></h3>
        <span class="status <?= $row['status'] ?>">
            <?= ucfirst($row['status']) ?>
        </span>
    </div>

    <!-- INFO -->
    <p><i class="ri-mail-line"></i><?= htmlspecialchars($row['email']) ?></p>
    <p><i class="ri-phone-line"></i><?= htmlspecialchars($row['phone']) ?></p>
    <p><i class="ri-graduation-cap-line"></i><?= htmlspecialchars($row['education']) ?></p>
    <p><i class="ri-calendar-line"></i><?= htmlspecialchars($row['applied_at']) ?></p>

    <!-- RESUME -->
    <?php if (!empty($row['resume_path'])): ?>
        <iframe src="<?= htmlspecialchars($row['resume_path']) ?>"></iframe>
    <?php else: ?>
        <p><strong>No Resume Uploaded</strong></p>
    <?php endif; ?>

    <!-- ACTIONS -->
    <form method="post" action="Status.php" class="action-buttons">
        <input type="hidden" name="id" value="<?= $row['applicant_id'] ?>">

        <button
            class="btn btn-approve"
            name="action"
            value="approve"
            <?= $row['status'] !== 'pending' ? 'disabled' : '' ?>>
            <i class="ri-check-line"></i> Approve
        </button>

        <button
            class="btn btn-reject"
            name="action"
            value="reject"
            <?= $row['status'] !== 'pending' ? 'disabled' : '' ?>>
            <i class="ri-close-line"></i> Reject
        </button>
    </form>

</div>

<?php endwhile; ?>
<?php else: ?>
<p>No applications found</p>
<?php endif; ?>

</div>

</body>
</html>
