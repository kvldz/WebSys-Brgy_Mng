<?php
session_start();
include 'db_connect.php'; // only if needed later

if (!isset($_SESSION['resident_id'])) {
    header('Location: residentlogin.html');
    exit();
}

// ✅ Make sure resident_name exists
$resident_name = isset($_SESSION['resident_name']) ? $_SESSION['resident_name'] : 'Resident';
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barangay Requests | IBSD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="resident_dashboard.css">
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
      <li class="nav-item"><a class="nav-link" href="residents_dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
      <li class="nav-item"><a class="nav-link active" href="resident_requests.php"><i class="fas fa-hand-holding-heart me-2"></i> Requests</a></li>
      <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="fas fa-bullhorn me-2"></i> Announcements</a></li>
    </ul>
  </div>

  <div id="content" class="p-4 flex-grow-1 unique-container">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4">
      <div>
        <h1 class="fw-bold text-dark mb-1">Barangay Service Requests</h1>
        <p class="text-muted mb-0">Request certificates, permits, or barangay assistance easily.</p>
      </div>
    </div>

    <!-- Request Tabs -->
    <ul class="nav nav-tabs mb-3" id="requestTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="cert-tab" data-bs-toggle="tab" data-bs-target="#cert" type="button">Certificate Request</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="permit-tab" data-bs-toggle="tab" data-bs-target="#permit" type="button">Permit Request</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="assist-tab" data-bs-toggle="tab" data-bs-target="#assist" type="button">Assistance Request</button>
      </li>
    </ul>

    <div class="tab-content" id="requestTabsContent">
      <!-- Certificate Request -->
      <div class="tab-pane fade show active" id="cert" role="tabpanel">
        <form action="submit_request.php" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-light shadow-sm">
          <h5 class="mb-3"><i class="fas fa-file-alt text-primary me-2"></i>Certificate Request</h5>
          <div class="mb-3">
            <label class="form-label fw-semibold">Type of Certificate</label>
            <select name="certificate_type" class="form-select" required>
              <option value="">Select certificate type</option>
              <option value="residency">Certificate of Residency</option>
              <option value="indigency">Certificate of Indigency</option>
              <option value="clearance">Barangay Clearance</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Purpose</label>
            <input type="text" name="purpose" class="form-control" placeholder="Enter purpose" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Upload Supporting Document (optional)</label>
            <input type="file" name="supporting_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
          </div>
          <button type="submit" class="btn btn-primary">Submit Request</button>
        </form>
      </div>

      <!-- Permit Request -->
      <div class="tab-pane fade" id="permit" role="tabpanel">
        <form action="submit_request.php" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-light shadow-sm">
          <h5 class="mb-3"><i class="fas fa-clipboard-check text-warning me-2"></i>Permit Request</h5>
          <div class="mb-3">
            <label class="form-label fw-semibold">Type of Permit</label>
            <select name="permit_type" class="form-select" required>
              <option value="">Select permit type</option>
              <option value="business">Business Permit</option>
              <option value="construction">Construction Permit</option>
              <option value="event">Event Permit</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="details" class="form-control" rows="3" placeholder="Provide details about your request"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Upload Supporting Document (optional)</label>
            <input type="file" name="supporting_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
          </div>
          <button type="submit" class="btn btn-warning">Submit Request</button>
        </form>
      </div>

      <!-- Assistance Request -->
      <div class="tab-pane fade" id="assist" role="tabpanel">
        <form action="submit_request.php" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-light shadow-sm">
          <h5 class="mb-3"><i class="fas fa-hands-helping text-success me-2"></i>Assistance Request</h5>
          <div class="mb-3">
            <label class="form-label fw-semibold">Type of Assistance</label>
            <select name="assistance_type" class="form-select" required>
              <option value="">Select assistance type</option>
              <option value="financial">Financial Assistance</option>
              <option value="medical">Medical Assistance</option>
              <option value="emergency">Emergency Help</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Details</label>
            <textarea name="details" class="form-control" rows="3" placeholder="Explain your request"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Upload Supporting Document (optional)</label>
            <input type="file" name="supporting_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
          </div>
          <button type="submit" class="btn btn-success">Submit Request</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
