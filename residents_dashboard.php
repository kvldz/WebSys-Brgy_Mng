<?php
session_start();

// ✅ Ensure db_connect.php exists and connection works
if (!file_exists('db_connect.php')) {
    die("<h3 style='color:red;text-align:center;margin-top:50px;'>❌ Database connection file not found (db_connect.php)</h3>");
}
include 'db_connect.php'; // ensure this defines $conn (mysqli)

if (!isset($conn) || !$conn instanceof mysqli) {
    die("<h3 style='color:red;text-align:center;margin-top:50px;'>❌ Database connection failed or not initialized properly.</h3>");
}

// ✅ Redirect if not logged in
if (!isset($_SESSION['resident_id'])) {
    header('Location: residentlogin.html');
    exit();
}

// ✅ Debugging line (optional - shows current user info if needed)
// echo "<pre>"; print_r($_SESSION); echo "</pre>";

$resident_id = (int) $_SESSION['resident_id'];
$resident_name = $_SESSION['resident_name'] ?? 'Resident';

/* -----------------------
   Certificate stats + list
   ----------------------- */
$cert_total = $cert_pending = $cert_approved = 0;
if ($stmt = $conn->prepare("
    SELECT COUNT(*) AS total,
           SUM(status = 'Pending') AS pending,
           SUM(status = 'Approved') AS approved
    FROM certificate_requests
    WHERE resident_id = ?
")) {
    $stmt->bind_param("i", $resident_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $cert_total = (int) ($res['total'] ?? 0);
    $cert_pending = (int) ($res['pending'] ?? 0);
    $cert_approved = (int) ($res['approved'] ?? 0);
    $stmt->close();
}

$list_result = null;
if ($q = $conn->prepare("SELECT certificate_type, purpose, status, requested_at FROM certificate_requests WHERE resident_id = ? ORDER BY requested_at DESC")) {
    $q->bind_param("i", $resident_id);
    $q->execute();
    $list_result = $q->get_result();
    $q->close();
}

/* -----------------------
   Permit stats + list
   ----------------------- */
$permit_total = $permit_pending = $permit_approved = 0;
if ($pstmt = $conn->prepare("
    SELECT COUNT(*) AS total,
           SUM(status = 'Pending') AS pending,
           SUM(status = 'Approved') AS approved
    FROM permit_requests
    WHERE resident_id = ?
")) {
    $pstmt->bind_param("i", $resident_id);
    $pstmt->execute();
    $res = $pstmt->get_result()->fetch_assoc();
    $permit_total = (int) ($res['total'] ?? 0);
    $permit_pending = (int) ($res['pending'] ?? 0);
    $permit_approved = (int) ($res['approved'] ?? 0);
    $pstmt->close();
}

$list_permit_result = null;
if ($pq = $conn->prepare("SELECT permit_type, details, status, requested_at FROM permit_requests WHERE resident_id = ? ORDER BY requested_at DESC")) {
    $pq->bind_param("i", $resident_id);
    $pq->execute();
    $list_permit_result = $pq->get_result();
    $pq->close();
}

/* -----------------------
   Assistance stats + list
   ----------------------- */
$assist_total = $assist_pending = $assist_approved = 0;
if ($astmt = $conn->prepare("
    SELECT COUNT(*) AS total,
           SUM(status = 'Pending') AS pending,
           SUM(status = 'Approved') AS approved
    FROM assistance_requests
    WHERE resident_id = ?
")) {
    $astmt->bind_param("i", $resident_id);
    $astmt->execute();
    $res = $astmt->get_result()->fetch_assoc();
    $assist_total = (int) ($res['total'] ?? 0);
    $assist_pending = (int) ($res['pending'] ?? 0);
    $assist_approved = (int) ($res['approved'] ?? 0);
    $astmt->close();
}

$list_assist_result = null;
if ($aq = $conn->prepare("SELECT assistance_type, details, status, requested_at FROM assistance_requests WHERE resident_id = ? ORDER BY requested_at DESC")) {
    $aq->bind_param("i", $resident_id);
    $aq->execute();
    $list_assist_result = $aq->get_result();
    $aq->close();
}

/* -----------------------
   ✅ Add error logging to diagnose “localhost not reachable”
   ----------------------- */
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Resident Dashboard | IBSD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="resident_dashboard.css">
  <style>
    .stat-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      cursor:pointer;
      transition: all .18s ease;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 6px 18px rgba(0,0,0,0.08); }
    .icon-box { padding:12px; border-radius:50%; }
  </style>
</head>
<body>
    <!-- 🔹 Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="resident_dashboard.php">
        <i class="fas fa-home text-warning me-2"></i> IBSD Resident
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="residentDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-user me-2 text-warning"></i>
              <span class="fw-semibold text-white">
                Welcome, <span class="text-warning"><?php echo htmlspecialchars($resident_name); ?></span>!
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="residentDropdown">
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-danger" href="logout.php">
                  <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

 <div class="d-flex flex-column flex-lg-row">
  <div id="sidebar" class="bg-light p-3 border-end shadow-sm">
    <h6 class="text-uppercase text-muted mt-2 mb-3">Navigation</h6>
    <ul class="nav nav-pills flex-column">
      <li class="nav-item"><a class="nav-link active" href="#"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="resident_requests.php"><i class="fas fa-hand-holding-heart me-2"></i> Requests</a></li>
      <li class="nav-item"><a class="nav-link" href="blotter_report.php"><i class="fas fa-gavel me-2"></i> Report a Blotter</a></li>
      <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="fas fa-bullhorn me-2"></i> Announcements</a></li>
    </ul>
  </div>

  <div id="content" class="p-4 flex-grow-1 unique-container">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4">
      <div>
        <h1 class="fw-bold text-dark mb-1">Resident Dashboard</h1>
        <p class="text-muted mb-0">View your requests and stay updated with barangay news.</p>
      </div>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="stat-card border-start border-primary border-4" data-bs-toggle="modal" data-bs-target="#certModal">
          <div>
            <h6>Certificate Requests</h6>
            <h2><?php echo $cert_total; ?></h2>
            <small class="text-muted">Pending: <?php echo $cert_pending; ?> • Approved: <?php echo $cert_approved; ?></small>
          </div>
          <div class="icon-box bg-primary bg-opacity-10 text-primary">
            <i class="fas fa-file-alt fa-2x"></i>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4">
        <div class="stat-card border-start border-warning border-4" data-bs-toggle="modal" data-bs-target="#permitModal">
          <div>
            <h6>Permit Requests</h6>
            <h2><?php echo $permit_total; ?></h2>
            <small class="text-muted">Pending: <?php echo $permit_pending; ?> • Approved: <?php echo $permit_approved; ?></small>
          </div>
          <div class="icon-box bg-warning bg-opacity-10 text-warning">
            <i class="fas fa-id-card fa-2x"></i>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4">
        <div class="stat-card border-start border-success border-4" data-bs-toggle="modal" data-bs-target="#assistModal">
          <div>
            <h6>Assistance Requests</h6>
            <h2><?php echo $assist_total; ?></h2>
            <small class="text-muted">Pending: <?php echo $assist_pending; ?> • Approved: <?php echo $assist_approved; ?></small>
          </div>
          <div class="icon-box bg-success bg-opacity-10 text-success">
            <i class="fas fa-hand-holding-heart fa-2x"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="data-card mb-4">
      <div class="data-card-header">
        <i class="fas fa-bullhorn me-2 text-warning"></i> Latest Announcements
      </div>
      <div class="data-card-body">
        <p class="text-muted">No new announcements at this time. Check back later.</p>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="certModal" tabindex="-1" aria-labelledby="certModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="certModalLabel"><i class="fas fa-file-alt me-2"></i> My Certificate Requests</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if ($list_result && $list_result->num_rows > 0): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
              <thead class="table-primary">
                <tr>
                  <th>Certificate Type</th>
                  <th>Purpose</th>
                  <th>Status</th>
                  <th>Date Requested</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $list_result->fetch_assoc()):
                  $status = $row['status'] ?? 'Pending';
                  $statusClass = ($status === 'Approved') ? 'success' : (($status === 'Pending') ? 'warning' : 'danger');
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($row['certificate_type']); ?></td>
                    <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                    <td><span class="badge bg-<?php echo $statusClass; ?>"><?php echo htmlspecialchars($status); ?></span></td>
                    <td><?php echo !empty($row['requested_at']) ? date('M d, Y h:i A', strtotime($row['requested_at'])) : '-'; ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="text-muted text-center mb-0">You have no certificate requests yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="permitModal" tabindex="-1" aria-labelledby="permitModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title" id="permitModalLabel"><i class="fas fa-id-card me-2"></i> My Permit Requests</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if ($list_permit_result && $list_permit_result->num_rows > 0): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
              <thead class="table-warning">
                <tr>
                  <th>Permit Type</th>
                  <th>Details</th>
                  <th>Status</th>
                  <th>Date Requested</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $list_permit_result->fetch_assoc()):
                  $status = $row['status'] ?? 'Pending';
                  $statusClass = ($status === 'Approved') ? 'success' : (($status === 'Pending') ? 'warning' : 'danger');
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($row['permit_type'] ?? $row['type'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['details'] ?? $row['purpose'] ?? ''); ?></td>
                    <td><span class="badge bg-<?php echo $statusClass; ?>"><?php echo htmlspecialchars($status); ?></span></td>
                    <td><?php echo !empty($row['requested_at']) ? date('M d, Y h:i A', strtotime($row['requested_at'])) : '-'; ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="text-muted text-center mb-0">You have no permit requests yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="assistModal" tabindex="-1" aria-labelledby="assistModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="assistModalLabel"><i class="fas fa-hand-holding-heart me-2"></i> My Assistance Requests</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if ($list_assist_result && $list_assist_result->num_rows > 0): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
              <thead class="table-success">
                <tr>
                  <th>Assistance Type</th>
                  <th>Details</th>
                  <th>Status</th>
                  <th>Date Requested</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $list_assist_result->fetch_assoc()):
                  $status = $row['status'] ?? 'Pending';
                  $statusClass = ($status === 'Approved') ? 'success' : (($status === 'Pending') ? 'warning' : 'danger');
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($row['assistance_type'] ?? $row['type'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['details'] ?? $row['purpose'] ?? ''); ?></td>
                    <td><span class="badge bg-<?php echo $statusClass; ?>"><?php echo htmlspecialchars($status); ?></span></td>
                    <td><?php echo !empty($row['requested_at']) ? date('M d, Y h:i A', strtotime($row['requested_at'])) : '-'; ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="text-muted text-center mb-0">You have no assistance requests yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
