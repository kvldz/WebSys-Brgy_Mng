<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: adminlogin.html');
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | IBSD - BIMO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="admindashboard.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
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
          <a 
            class="nav-link dropdown-toggle d-flex align-items-center" 
            href="#" 
            id="adminDropdown" 
            role="button" 
            data-bs-toggle="dropdown" 
            aria-expanded="false"
          >
            <i class="fas fa-user-shield me-2 text-warning"></i>
            <span class="fw-semibold text-white">
              Welcome, <span class="text-warning"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>!
            </span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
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


    <div class="d-flex">
        <div id="sidebar" class="bg-light p-3 border-end">
            <h6 class="text-uppercase text-muted mt-2 mb-3">Core Modules</h6>
            <ul class="nav nav-pills flex-column">
                <li class="nav-item"><a class="nav-link active" href="admin_dashboard.php"><i class="fas fa-chart-line me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_approval.php"><i class="fas fa-user-check me-2"></i> Admin Approval</a></li>
                <li class="nav-item"><a class="nav-link" href="resident_management.html"><i class="fas fa-users me-2"></i> Residents</a></li>
                <li class="nav-item"><a class="nav-link" href="certificate_management.html"><i class="fas fa-file-alt me-2"></i> Certificates</a></li>
                <li class="nav-item"><a class="nav-link" href="blotter_management.html"><i class="fas fa-gavel me-2"></i> Blotter/KP</a></li>
            </ul>

            <h6 class="text-uppercase text-muted mt-4 mb-3">Data & Reports</h6>
            <ul class="nav nav-pills flex-column">
                <li class="nav-item"><a class="nav-link" href="reports.html"><i class="fas fa-chart-bar me-2"></i> Reports & Stats</a></li>
                <li class="nav-item"><a class="nav-link" href="announcement_editor.html"><i class="fas fa-bullhorn me-2"></i> Announcements</a></li>
            </ul>
        </div>

        <div id="content" class="p-4 flex-grow-1">
            <h1 class="mb-4 text-dark">Administrative Overview 📊</h1>
            
            <div class="row g-4 mb-5">
                
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-primary text-white shadow h-100">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h5 class="card-title text-uppercase">Total Residents</h5>
                                    <h1 class="card-text fw-bold">12,450</h1>
                                </div>
                                <div class="col-4 text-end">
                                    <i class="fas fa-users fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card bg-warning text-dark shadow h-100">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h5 class="card-title text-uppercase">Pending Requests</h5>
                                    <h1 class="card-text fw-bold">48</h1>
                                </div>
                                <div class="col-4 text-end">
                                    <i class="fas fa-file-import fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card bg-danger text-white shadow h-100">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h5 class="card-title text-uppercase">Active Blotter Cases</h5>
                                    <h1 class="card-text fw-bold">12</h1>
                                </div>
                                <div class="col-4 text-end">
                                    <i class="fas fa-gavel fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card bg-success text-white shadow h-100">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h5 class="card-title text-uppercase">New Registrations (7D)</h5>
                                    <h1 class="card-text fw-bold">35</h1>
                                </div>
                                <div class="col-4 text-end">
                                    <i class="fas fa-user-plus fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <div class="row g-4">
                
                <div class="col-xl-7">
                    <div class="card shadow h-100">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0"><i class="fas fa-list-ul me-2 text-warning"></i> Action Required: Certificate Requests</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Resident</th>
                                            <th>Type</th>
                                            <th>Date Filed</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>REQ-401</td>
                                            <td>Dela Cruz, M.</td>
                                            <td>Clearance</td>
                                            <td>Oct 25, 2025</td>
                                            <td><button class="btn btn-sm btn-outline-warning">Review</button></td>
                                        </tr>
                                        <tr>
                                            <td>REQ-402</td>
                                            <td>Santos, J.</td>
                                            <td>Indigency</td>
                                            <td>Oct 25, 2025</td>
                                            <td><button class="btn btn-sm btn-outline-warning">Review</button></td>
                                        </tr>
                                        <tr>
                                            <td>REQ-403</td>
                                            <td>Reyes, L.</td>
                                            <td>Residency</td>
                                            <td>Oct 24, 2025</td>
                                            <td><button class="btn btn-sm btn-outline-warning">Review</button></td>
                                        </tr>
                                        </tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-white border-0 text-end">
                                <a href="certificate_management.html" class="small text-muted">View all 48 pending requests &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5">
                    <div class="card shadow h-100">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0"><i class="fas fa-chart-pie me-2 text-primary"></i> Demographic Snapshot</h5>
                        </div>
                        <div class="card-body text-center d-flex align-items-center justify-content-center">
                            <p class="text-muted">A **Population Breakdown Chart** will appear here. (e.g., Voters vs. Non-Voters)</p>
                        </div>
                        <div class="card-footer bg-white border-0 text-end">
                            <a href="reports.html" class="small text-muted">Generate Full Report &rarr;</a>
                        </div>
                    </div>
                </div>
            </div> </div> </div>

    <script>
  fetch('admin.php')
    .then(response => response.json())
    .then(data => {
      if (data.loggedIn) {
        document.getElementById('adminName').textContent = data.name;
      } else {
        window.location.href = 'adminlogin.html';
      }
    })
    .catch(err => {
      console.error('Error fetching admin name:', err);
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</body>
</html>
