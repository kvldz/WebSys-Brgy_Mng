<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.html");
    exit;
}

$host = 'localhost:3306';
$db   = 'ibsd_db';
$user = 'root';
$pass = 'Imnotready!@';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

if (isset($_GET['action'])) {
    header('Content-Type: application/json');

    $action = $_GET['action'];

    if ($action === 'list') {
        try {
            $stmt = $pdo->query("SELECT id, name, email, status FROM admins WHERE status = 'pending'");
            $admins = $stmt->fetchAll();
            echo json_encode($admins);
        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
    }

    if (in_array($action, ['approve', 'reject'])) {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode(['error' => 'Missing admin ID.']);
            exit;
        }

        $newStatus = ($action === 'approve') ? 'approved' : 'rejected';
        try {
            $stmt = $pdo->prepare("UPDATE admins SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $id]);
            echo json_encode(['success' => true, 'message' => "Admin successfully $newStatus."]);
        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
    }

    echo json_encode(['error' => 'Invalid action']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Approval | IBSD</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <link rel="stylesheet" href="admindashboard.css">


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
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php"><i class="fas fa-chart-line me-2"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link active" href="admin_approval.php"><i class="fas fa-user-check me-2"></i> Admin Approval</a></li>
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


  <div class="container my-5">
    <div class="text-center mb-4">
      <h2 class="fw-bold text-maroon"><i class="fas fa-user-check me-2"></i>Admin Request Panel</h2>
      <p class="text-secondary">Review pending administrator registrations below.</p>
    </div>

    <div id="messageBox"></div>

    <div class="table-responsive shadow rounded">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-maroon text-white">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody id="adminTableBody">
          <tr><td colspan="5" class="text-center text-muted py-4">Loading...</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <script>
  async function loadAdmins() {
    try {
      const res = await fetch('admin_approval.php?action=list');
      const data = await res.json();
      const tbody = document.getElementById('adminTableBody');
      tbody.innerHTML = '';

      if (!Array.isArray(data) || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-success py-4">No pending admin approvals.</td></tr>';
        return;
      }

      data.forEach(admin => {
        tbody.innerHTML += `
          <tr>
            <td>${admin.id}</td>
            <td>${admin.name}</td>
            <td>${admin.email}</td>
            <td><span class="badge bg-warning text-dark">${admin.status}</span></td>
            <td class="text-center">
              <button class="btn btn-success btn-sm me-2" onclick="updateStatus(${admin.id}, 'approve')">
                <i class="fas fa-check me-1"></i>Approve
              </button>
              <button class="btn btn-danger btn-sm" onclick="updateStatus(${admin.id}, 'reject')">
                <i class="fas fa-times me-1"></i>Reject
              </button>
            </td>
          </tr>`;
      });
    } catch (err) {
      console.error(err);
      document.getElementById('adminTableBody').innerHTML =
        '<tr><td colspan="5" class="text-center text-danger py-4">Error loading data.</td></tr>';
    }
  }

  async function updateStatus(id, action) {
    try {
      const res = await fetch(`admin_approval.php?action=${action}&id=${id}`);
      const data = await res.json();
      const box = document.getElementById('messageBox');

      if (data.success) {
        box.innerHTML = `<div class="alert alert-success text-center shadow-sm">${data.message}</div>`;
      } else {
        box.innerHTML = `<div class="alert alert-danger text-center shadow-sm">${data.error || 'Action failed.'}</div>`;
      }

      loadAdmins();
    } catch (err) {
      document.getElementById('messageBox').innerHTML =
        `<div class="alert alert-danger text-center shadow-sm">Error: ${err.message}</div>`;
    }
  }

  document.addEventListener('DOMContentLoaded', loadAdmins);
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
