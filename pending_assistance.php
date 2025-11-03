<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: adminlogin.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['request_id'])) {
    $request_id = intval($_POST['request_id']);
    $action = $_POST['action'] === 'approve' ? 'Approved' : 'Denied';

    $stmt = $conn->prepare("UPDATE assistance_requests SET status=? WHERE request_id=?");
    $stmt->bind_param("si", $action, $request_id);

    if ($stmt->execute()) {
        $_SESSION['flash_message'] = "Request #$request_id has been marked as <strong>$action</strong>.";
    } else {
        $_SESSION['flash_message'] = "⚠️ Failed to update request #$request_id.";
    }
    $stmt->close();

    header("Location: pending_assistance.php");
    exit();
}

$query = "
    SELECT 
        ar.request_id, 
        r.fullname, 
        ar.assistance_type, 
        ar.details, 
        ar.file_path,
        ar.requested_at 
    FROM assistance_requests ar
    JOIN residents r ON ar.resident_id = r.id
    WHERE ar.status = 'Pending'
    ORDER BY ar.requested_at DESC
";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pending Assistance Requests | IBSD Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="admindashboard.css">

</head>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="admin_dashboard.php">
        <i class="fas fa-server me-2 text-warning"></i>IBSD Admin
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-user-shield me-2 text-warning"></i>
              <span class="fw-semibold text-white">
                Welcome, <span class="text-warning"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>!
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="d-flex flex-column flex-lg-row">

    <div id="sidebar" class="bg-light p-3 border-end shadow-sm" style="min-width:250px;">
      <h6 class="text-uppercase text-muted mt-2 mb-3">Core Modules</h6>
      <ul class="nav nav-pills flex-column">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php"><i class="fas fa-chart-line me-2"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_approval.php"><i class="fas fa-user-check me-2"></i> Admin Approval</a></li>
        <li class="nav-item"><a class="nav-link" href="resident_management.php"><i class="fas fa-users me-2"></i> Residents</a></li>
      </ul>

      <h6 class="text-uppercase text-muted mt-4 mb-3">For Approval / To-Do Tasks</h6>
      <ul class="nav nav-pills flex-column">
        <li class="nav-item"><a class="nav-link active" href="pending_assistance.php"><i class="fas fa-hand-holding-heart me-2 text-danger"></i> Assistance Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="pending_certificates.php"><i class="fas fa-file-signature me-2 text-primary"></i> Certificate Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="pending_permits.php"><i class="fas fa-clipboard-check me-2 text-success"></i> Permit Requests</a></li>
      </ul>

      <h6 class="text-uppercase text-muted mt-4 mb-3">Data & Reports</h6>
      <ul class="nav nav-pills flex-column">
        <li class="nav-item"><a class="nav-link" href="reports.php"><i class="fas fa-chart-bar me-2"></i> Reports & Stats</a></li>
        <li class="nav-item"><a class="nav-link" href="announcement_editor.php"><i class="fas fa-bullhorn me-2"></i> Announcements</a></li>
      </ul>
    </div>

<body class="bg-light">
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-hand-holding-heart text-danger me-2"></i> Pending Assistance Requests</h2>
        <a href="admin_dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>

  </div>

  <?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-info alert-dismissible fade show">
      <?= $_SESSION['flash_message']; unset($_SESSION['flash_message']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="table-responsive shadow-sm">
    <table class="table table-hover align-middle bg-white">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Resident</th>
          <th>Type</th>
          <th>Details</th>
          <th>Attachment</th>
          <th>Requested At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['request_id']) ?></td>
              <td><?= htmlspecialchars($row['fullname']) ?></td>
              <td><?= htmlspecialchars($row['assistance_type']) ?></td>
              <td><?= htmlspecialchars($row['details']) ?></td>
              <td>
                <?php if (!empty($row['file_path'])): ?>
                  <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-file-alt"></i> View
                  </a>
                <?php else: ?>
                  <span class="text-muted">No file</span>
                <?php endif; ?>
              </td>
              <td><?= date('M d, Y h:i A', strtotime($row['requested_at'])) ?></td>
              <td>
                <form method="post" class="d-inline">
                  <input type="hidden" name="request_id" value="<?= $row['request_id'] ?>">
                  <button name="action" value="approve" class="btn btn-success btn-sm"><i class="fas fa-check"></i></button>
                  <button name="action" value="deny" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center text-muted py-4">
              <i class="fas fa-info-circle"></i> No pending assistance requests found.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
