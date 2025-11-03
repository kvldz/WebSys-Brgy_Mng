<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'db_connect.php'; // must create $conn (mysqli)

if (!isset($_SESSION['admin_id'])) {
    header('Location: adminlogin.html');
    exit();
}


function time_elapsed_string($datetime, $full = false) {
    $tz = new DateTimeZone('Asia/Manila');
    $now = new DateTime('now', $tz);

    try {
        $ago = new DateTime($datetime, $tz);
    } catch (Exception $e) {
        $ago = new DateTime($datetime);
        $ago->setTimezone($tz);
    }

    $diff = $now->getTimestamp() - $ago->getTimestamp();
    if ($diff < 0) {
        return 'just now';
    }

    if ($diff < 5) {
        return 'just now';
    }

    $units = [
        'year'   => 365*24*60*60,
        'month'  => 30*24*60*60,
        'day'    => 24*60*60,
        'hour'   => 60*60,
        'minute' => 60,
        'second' => 1,
    ];

    $parts = [];
    foreach ($units as $name => $seconds) {
        $count = floor($diff / $seconds);
        if ($count > 0) {
            $parts[$name] = $count;
            $diff -= $count * $seconds;
            if (!$full) break; 
        }
    }

    $strings = [];
    foreach ($parts as $name => $count) {
        $strings[] = $count . ' ' . $name . ($count > 1 ? 's' : '');
    }

    return $full ? implode(', ', $strings) . ' ago' : $strings[0] . ' ago';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['req_type'], $_POST['request_id'])) {
    $action = $_POST['action'] === 'approve' ? 'Approved' : 'Denied';
    $req_type = $_POST['req_type']; 
    $request_id = intval($_POST['request_id']);

    $table = '';
    switch ($req_type) {
        case 'assistance':
            $table = 'assistance_requests';
            $idcol = 'request_id';
            break;
        case 'certificate':
            $table = 'certificate_requests';
            $idcol = 'request_id';
            break;
        case 'permit':
            $table = 'permit_requests';
            $idcol = 'request_id';
            break;
        default:
            $table = '';
    }

    if ($table) {
        $stmt = $conn->prepare("UPDATE {$table} SET status = ? WHERE {$idcol} = ?");
        if ($stmt) {
            $stmt->bind_param("si", $action, $request_id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['flash'] = "Request #{$request_id} ({$req_type}) marked as {$action}.";
        } else {
            $_SESSION['flash'] = "Failed to prepare update for {$req_type}.";
        }
    } else {
        $_SESSION['flash'] = "Invalid request type.";
    }

    header("Location: admin_dashboard.php");
    exit();
}

$total_residents = 0;
$total_pending_requests = 0;

$qr = $conn->query("SELECT COUNT(*) AS total FROM residents");
if ($qr && $r = $qr->fetch_assoc()) $total_residents = (int)$r['total'];

$pending_total = 0;
$q = $conn->query("SELECT COUNT(*) AS cnt FROM assistance_requests WHERE status='Pending'");
if ($q && $x = $q->fetch_assoc()) $pending_total += (int)$x['cnt'];
$q = $conn->query("SELECT COUNT(*) AS cnt FROM certificate_requests WHERE status='Pending'");
if ($q && $x = $q->fetch_assoc()) $pending_total += (int)$x['cnt'];
$q = $conn->query("SELECT COUNT(*) AS cnt FROM permit_requests WHERE status='Pending'");
if ($q && $x = $q->fetch_assoc()) $pending_total += (int)$x['cnt'];

$total_pending_requests = $pending_total;

$topLimit = 5;
$merged_sql = "
    SELECT 'assistance' AS type, ar.request_id, r.fullname, ar.assistance_type AS r_type, ar.details, ar.file_path, ar.status, ar.requested_at
    FROM assistance_requests ar
    JOIN residents r ON ar.resident_id = r.id
    WHERE ar.status = 'Pending'
    UNION ALL
    SELECT 'certificate' AS type, cr.request_id, r.fullname, cr.certificate_type AS r_type, cr.purpose AS details, cr.file_path, cr.status, cr.requested_at
    FROM certificate_requests cr
    JOIN residents r ON cr.resident_id = r.id
    WHERE cr.status = 'Pending'
    UNION ALL
    SELECT 'permit' AS type, pr.request_id, r.fullname, pr.permit_type AS r_type, pr.details, pr.file_path, pr.status, pr.requested_at
    FROM permit_requests pr
    JOIN residents r ON pr.resident_id = r.id
    WHERE pr.status = 'Pending'
    ORDER BY requested_at DESC
    LIMIT ?
";
$stmt = $conn->prepare($merged_sql);
if ($stmt) {
    $stmt->bind_param("i", $topLimit);
    $stmt->execute();
    $top_result = $stmt->get_result();
} else {
    $top_result = false;
}

$all_sql = "
    SELECT 'assistance' AS type, ar.request_id, r.fullname, ar.assistance_type AS r_type, ar.details, ar.file_path, ar.status, ar.requested_at
    FROM assistance_requests ar
    JOIN residents r ON ar.resident_id = r.id
    WHERE ar.status = 'Pending'
    UNION ALL
    SELECT 'certificate' AS type, cr.request_id, r.fullname, cr.certificate_type AS r_type, cr.purpose AS details, cr.file_path, cr.status, cr.requested_at
    FROM certificate_requests cr
    JOIN residents r ON cr.resident_id = r.id
    WHERE cr.status = 'Pending'
    UNION ALL
    SELECT 'permit' AS type, pr.request_id, r.fullname, pr.permit_type AS r_type, pr.details, pr.file_path, pr.status, pr.requested_at
    FROM permit_requests pr
    JOIN residents r ON pr.resident_id = r.id
    WHERE pr.status = 'Pending'
    ORDER BY requested_at DESC
";
$all_result = $conn->query($all_sql);

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Admin Dashboard | IBSD - BIMO</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="admindashboard.css">
  <style>
    .stat-card{ display:flex; justify-content:space-between; align-items:center; background:#fff; border-radius:10px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
    .icon-box{ width:50px; height:50px; display:flex; align-items:center; justify-content:center; border-radius:50%;}
    .data-card{ background:#fff; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); overflow:hidden; margin-bottom:16px;}
    .data-card-header{ background:#343a40; color:#ffc107; font-weight:600; padding:12px 16px;}
    .small-duration{ font-size:0.9rem; color:#6c757d; }
  </style>
</head>
<body>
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
        <li class="nav-item"><a class="nav-link active" href="admin_dashboard.php"><i class="fas fa-chart-line me-2"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_approval.php"><i class="fas fa-user-check me-2"></i> Admin Approval</a></li>
        <li class="nav-item"><a class="nav-link" href="resident_management.php"><i class="fas fa-users me-2"></i> Residents</a></li>
      </ul>

      <h6 class="text-uppercase text-muted mt-4 mb-3">For Approval / To-Do Tasks</h6>
      <ul class="nav nav-pills flex-column">
        <li class="nav-item"><a class="nav-link" href="pending_assistance.php"><i class="fas fa-hand-holding-heart me-2 text-danger"></i> Assistance Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="pending_certificates.php"><i class="fas fa-file-signature me-2 text-primary"></i> Certificate Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="pending_permits.php"><i class="fas fa-clipboard-check me-2 text-success"></i> Permit Requests</a></li>
      </ul>

      <h6 class="text-uppercase text-muted mt-4 mb-3">Data & Reports</h6>
      <ul class="nav nav-pills flex-column">
        <li class="nav-item"><a class="nav-link" href="reports.php"><i class="fas fa-chart-bar me-2"></i> Reports & Stats</a></li>
        <li class="nav-item"><a class="nav-link" href="announcement_editor.php"><i class="fas fa-bullhorn me-2"></i> Announcements</a></li>
      </ul>
    </div>

    <div id="content" class="p-4 flex-grow-1 unique-container">
      <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4">
        <div>
          <h1 class="fw-bold text-dark mb-1">Administrative Overview</h1>
          <p class="text-muted mb-0">Monitor system insights and ongoing activities at a glance.</p>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="stat-card border-start border-primary border-4">
            <div>
              <h6>Total Residents</h6>
              <h2><?php echo number_format($total_residents); ?></h2>
            </div>
            <div class="icon-box bg-primary bg-opacity-10 text-primary">
              <i class="fas fa-users fa-2x"></i>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
          <div class="stat-card border-start border-warning border-4">
            <div>
              <h6>Pending Requests</h6>
              <h2><?php echo number_format($total_pending_requests); ?></h2>
            </div>
            <div class="icon-box bg-warning bg-opacity-10 text-warning">
              <i class="fas fa-file-import fa-2x"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="data-card">
        <div class="data-card-header">
          <i class="fas fa-list-ul me-2 text-warning"></i> Recent Pending Requests (5)
        </div>

        <div class="table-responsive">
          <table class="table align-middle table-hover mb-0">
            <thead class="text-white bg-dark">
              <tr>
                <th>ID</th>
                <th>Resident</th>
                <th>Request Type</th>
                <th>Summary</th>
                <th>Requested</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if ($top_result && $top_result->num_rows > 0):
                  while ($row = $top_result->fetch_assoc()):
                      $id = htmlspecialchars($row['request_id']);
                      $resident = htmlspecialchars($row['fullname']);
                      $rtype = htmlspecialchars($row['type']); // assistance|certificate|permit
                      $r_type_label = htmlspecialchars($row['r_type']); // e.g. Certificate Type / Permit Type / Assistance Type
                      $summary = htmlspecialchars(mb_strimwidth($row['details'] ?? $row['purpose'] ?? '', 0, 60, '...'));
                      $requested_at = $row['requested_at'];
                      $ago = time_elapsed_string($requested_at);
                      $file_path = $row['file_path'] ?? '';
                      ?>
                      <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $resident; ?></td>
                        <td><?php echo ucfirst($rtype) . " — " . $r_type_label; ?></td>
                        <td>
                          <?php echo $summary; ?>
                          <?php if (!empty($file_path)): ?>
                            <div><a href="<?php echo htmlspecialchars($file_path); ?>" target="_blank" class="small"><i class="fas fa-file-alt"></i> file</a></div>
                          <?php endif; ?>
                        </td>
                        <td>
                          <div><?php echo date('M d, Y h:i A', strtotime($requested_at)); ?></div>
                          <div class="small-duration"><?php echo $ago; ?></div>
                        </td>
                      </tr>
                  <?php
                  endwhile;
              else:
                  echo "<tr><td colspan='5' class='text-center text-muted py-4'>No pending requests.</td></tr>";
              endif;
              ?>
            </tbody>
          </table>
        </div>

        <div class="text-center p-3">
          <button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#allPendingModal">
            <i class="fas fa-eye me-2"></i> View All Pending (<?php echo number_format($total_pending_requests); ?>)
          </button>
        </div>
      </div>

    </div>
  </div>

  <div class="modal fade" id="allPendingModal" tabindex="-1" aria-labelledby="allPendingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header bg-dark text-warning">
          <h5 class="modal-title" id="allPendingModalLabel"><i class="fas fa-list-ul me-2"></i> All Pending Requests</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <?php if ($all_result && $all_result->num_rows > 0): ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle">
                <thead class="table-dark">
                  <tr>
                    <th>#</th>
                    <th>ID</th>
                    <th>Resident</th>
                    <th>Type</th>
                    <th>Summary</th>
                    <th>Attachment</th>
                    <th>Requested</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $count = 0;
                  while ($r = $all_result->fetch_assoc()):
                      $count++;
                      $request_id = (int)$r['request_id'];
                      $resident = htmlspecialchars($r['fullname']);
                      $type = $r['type']; 
                      $type_label = htmlspecialchars($r['r_type']); 
                      $details = htmlspecialchars($r['details'] ?? '');
                      $file = $r['file_path'] ?? '';
                      $requested_at = $r['requested_at'];
                      $ago = time_elapsed_string($requested_at);
                      ?>
                      <tr>
                        <td><?php echo $count; ?></td>
                        <td><?php echo $request_id; ?></td>
                        <td><?php echo $resident; ?></td>
                        <td><?php echo ucfirst($type) . " — " . $type_label; ?></td>
                        <td style="max-width:280px;"><?php echo mb_strimwidth($details, 0, 120, '...'); ?></td>
                        <td>
                          <?php if (!empty($file)): ?>
                            <a href="<?php echo htmlspecialchars($file); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                              <i class="fas fa-file-alt"></i> View
                            </a>
                            <a href="<?php echo htmlspecialchars($file); ?>" download class="btn btn-sm btn-outline-secondary">
                              <i class="fas fa-download"></i>
                            </a>
                          <?php else: ?>
                            <span class="text-muted">No file</span>
                          <?php endif; ?>
                        </td>
                        <td>
                         <div><?php echo date('M d, Y h:i A', strtotime($requested_at)); ?></div>
                        <div class="small-duration"><?php echo time_elapsed_string($requested_at); ?></div>
                        </td>
                        <td>
                          <form method="post" style="display:inline-block;margin-right:6px;">
                            <input type="hidden" name="req_type" value="<?php echo htmlspecialchars($type); ?>">
                            <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                            <button name="action" value="approve" class="btn btn-success btn-sm" onclick="return confirm('Approve this request?');"><i class="fas fa-check"></i></button>
                          </form>
                          <form method="post" style="display:inline-block;">
                            <input type="hidden" name="req_type" value="<?php echo htmlspecialchars($type); ?>">
                            <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                            <button name="action" value="deny" class="btn btn-danger btn-sm" onclick="return confirm('Deny this request?');"><i class="fas fa-times"></i></button>
                          </form>
                        </td>
                      </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-center text-muted">No pending requests found.</p>
          <?php endif; ?>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <?php if (isset($_SESSION['flash'])): ?>
    <div class="position-fixed bottom-0 end-0 m-3" style="z-index:2000;">
      <div class="alert alert-info alert-dismissible fade show">
        <?php echo $_SESSION['flash']; unset($_SESSION['flash']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
