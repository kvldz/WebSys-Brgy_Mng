<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
  header("Location: adminlogin.html");
  exit;
}

require_once 'db_connect.php';

if (!isset($conn)) {
  die("Database connection not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resident Management | IBSD</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
    <div id="sidebar" class="p-3 border-end shadow-sm">
      <h6 class="text-uppercase text-muted mt-2 mb-3">Core Modules</h6>
      <ul class="nav nav-pills flex-column">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php"><i class="fas fa-chart-line me-2"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_approval.php"><i class="fas fa-user-check me-2"></i> Admin Approval</a></li>
        <li class="nav-item"><a class="nav-link active" href="resident_management.php"><i class="fas fa-users me-2"></i> Residents</a></li>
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

    <div class="p-4 flex-grow-1">
      <h2 class="fw-bold mb-4"><i class="fas fa-users me-2 text-primary"></i>Resident Management</h2>

      <div id="messageBox"></div>

      <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Address</th>
              <th>Birthday</th>
              <th>Created At</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="residentTableBody">
            <?php
              $sql = "SELECT * FROM residents ORDER BY created_at DESC";
              $result = $conn->query($sql);

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<tr>
                          <td>{$row['id']}</td>
                          <td>".htmlspecialchars($row['fullname'])."</td>
                          <td>".htmlspecialchars($row['email'])."</td>
                          <td>".htmlspecialchars($row['phone'])."</td>
                          <td>".htmlspecialchars($row['address'])."</td>
                          <td>".htmlspecialchars($row['birthday'])."</td>
                          <td>".date('M d, Y h:i A', strtotime($row['created_at']))."</td>
                          <td class='text-center'>
                            <button class='btn btn-sm btn-edit me-2' onclick='openEditModal(".json_encode($row).")'><i class='fas fa-edit'></i></button>
                            <button class='btn btn-sm btn-delete' onclick='confirmDelete({$row['id']})'><i class='fas fa-trash-alt'></i></button>
                          </td>
                        </tr>";
                }
              } else {
                echo "<tr><td colspan='8' class='text-center text-muted py-4'>No residents found.</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="modal fade" id="editResidentModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Resident</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editResidentForm">
          <div class="modal-body">
            <input type="hidden" id="editId" name="id">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" id="editFullname" name="fullname" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Address</label>
              <input type="text" id="editAddress" name="address" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Birthday</label>
              <input type="date" id="editBirthday" name="birthday" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="deleteResidentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title"><i class="fas fa-trash me-2"></i>Confirm Delete</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <p>Are you sure you want to delete this resident?</p>
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button id="confirmDeleteBtn" class="btn btn-danger">Delete</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let deleteId = null;

    function openEditModal(resident) {
      document.getElementById('editId').value = resident.id;
      document.getElementById('editFullname').value = resident.fullname;
      document.getElementById('editAddress').value = resident.address;
      document.getElementById('editBirthday').value = resident.birthday;
      new bootstrap.Modal(document.getElementById('editResidentModal')).show();
    }

    document.getElementById('editResidentForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);
      const res = await fetch('resident_update.php', { method: 'POST', body: formData });
      const data = await res.json();
      location.reload();
    });

    function confirmDelete(id) {
      deleteId = id;
      new bootstrap.Modal(document.getElementById('deleteResidentModal')).show();
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
      const res = await fetch('resident_delete.php?id=' + deleteId);
      const data = await res.json();
      location.reload();
    });
  </script>
</body>
</html>
