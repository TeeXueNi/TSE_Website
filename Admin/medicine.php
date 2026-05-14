<?php
    session_start();
    include "../dbconnection.php";

    if (!isset($_SESSION["Admin_Name"])) {
      header("location:pages-login.php");
      exit;
    }

    $currentAdmin = $_SESSION["Admin_ID"];
    $sql = "SELECT * FROM `admin` WHERE Admin_ID = '$currentAdmin'";

    $gotResult = mysqli_query($con, $sql);

    if ($gotResult && mysqli_num_rows($gotResult) > 0) {
        $row = mysqli_fetch_array($gotResult);
        $name = $row['name'];
        $title = "Admin";
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["add_medicine"])) {
            $medicineName = $_POST["name"];
            $medicineDetail = $_POST["medicine_detail"];
            $price = $_POST["price"];
            
            $sql = "INSERT INTO medicine (name, medicine_detail, price) VALUES (?, ?, ?)";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("ssd", $medicineName, $medicineDetail, $price);
            
            if ($stmt->execute()) {
                echo "<script>alert('New medicine added successfully!'); window.location.replace('medicine.php');</script>";
            } else {
                echo "<script>alert('Error adding medicine: " . addslashes($stmt->error) . "'); window.location.replace('medicine.php');</script>";
            }
            $stmt->close();
        } elseif (isset($_POST["edit_medicine"])) {
            $medicineId = $_POST["medicine_id"];
            $medicineName = $_POST["name"];
            $medicineDetail = $_POST["medicine_detail"];
            $price = $_POST["price"];
            
            $sql = "UPDATE medicine SET name = ?, medicine_detail = ?, price = ? WHERE Medicine_ID = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("ssdi", $medicineName, $medicineDetail, $price, $medicineId);
            
            if ($stmt->execute()) {
                echo "<script>alert('Medicine updated successfully!'); window.location.replace('medicine.php');</script>";
            } else {
                echo "<script>alert('Error updating medicine: " . addslashes($stmt->error) . "'); window.location.replace('medicine.php');</script>";
            }
            $stmt->close();
        }
    }

    // Handle delete request
    if (isset($_GET["delete"])) {
        $medicineId = $_GET["delete"];
        
        $sql = "DELETE FROM medicine WHERE Medicine_ID = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $medicineId);
        
        if ($stmt->execute()) {
            echo "<script>alert('Medicine deleted successfully!'); window.location.replace('medicine.php');</script>";
        } else {
            echo "<script>alert('Error deleting medicine: " . addslashes($stmt->error) . "'); window.location.replace('medicine.php');</script>";
        }
        $stmt->close();
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Medicine Management - Clinic Management System</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <link href="assets/css/style.css" rel="stylesheet">

</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <i class="bi bi-list toggle-sidebar-btn me-3"></i>
      <a href="dashboard.php" class="logo">
        <img src="https://mrichealthcare.com/wp-content/uploads/2025/03/MRIC-Healthcare-Logo.svg" alt="MRIC Healthcare Logo" style="height: 15px;">
      </a>
    </div>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item dropdown pe-3">
        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $name; ?></span>
        </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          <li class="dropdown-header">
              <h6><?php echo $name; ?></h6>
              <span><?php echo $title; ?></span>
          </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.php">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-login.php" onclick="return confirmLogout();">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul>
        </li>
      </ul>
    </nav>
  </header>

  <aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="dashboard.php">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <!-- Management Section -->
    <li class="nav-heading">Management</li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="admin.php">
        <i class="ri-admin-fill"></i>
        <span>Admin</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="doctor.php">
        <i class="ri-user-heart-fill"></i>
        <span>Doctors</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="patient.php">
        <i class="bx bx-group"></i>
        <span>Patients</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="medicine.php">
        <i class="ri-capsule-fill"></i>
        <span>Medicine</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="appointment.php">
        <i class="ri-calendar-check-fill"></i>
        <span>Appointments</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="treatment.php">
        <i class="ri-stethoscope-fill"></i>
        <span>Treatment</span>
      </a>
    </li>

    <!-- Account Section -->
    <li class="nav-heading">Account</li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="users-profile.php">
        <i class="bx bxs-user-circle"></i>
        <span>Profile</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="pages-login.php" onclick="return confirmLogout();">
        <i class="bx bxs-log-out"></i>
        <span>Sign Out</span>
      </a>
    </li>

  </ul>
</aside>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Medicine Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item">Management</li>
          <li class="breadcrumb-item active">Medicine</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <!-- Medicine List -->
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title">Medicine List</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMedicineModal">
                  <i class="ri-add-line"></i> Add Medicine
                </button>
              </div>
              
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>Medicine ID</th>
                    <th>Name</th>
                    <th>Details</th>
                    <th>Price (RM)</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>

                <?php
                    $medicineSql = "SELECT * FROM medicine ORDER BY name";
                    $medicineResult = $con->query($medicineSql);

                    if ($medicineResult->num_rows > 0) {
                      while ($medicineRow = $medicineResult->fetch_assoc()) {
                        // Medicine Details Modal
                        echo "<div class='modal fade' id='medicineDetailsModal_" . $medicineRow['Medicine_ID'] . "' tabindex='-1' aria-labelledby='medicineDetailsModalLabel' aria-hidden='true'>";
                        echo "<div class='modal-dialog modal-dialog-centered modal-lg'>";
                        echo "<div class='modal-content'>";
                        echo "<div class='modal-header'>";
                        echo "<h5 class='modal-title' id='medicineDetailsModalLabel'>Medicine Details</h5>";
                        echo "<button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>";
                        echo "</div>";
                        echo "<div class='modal-body'>";
                        
                        echo '<div class="row detail border-bottom py-2">';
                        echo '<div class="col-sm-3"><strong>Medicine ID:</strong></div>';
                        echo '<div class="col-sm-9">' . $medicineRow['Medicine_ID'] . '</div>';
                        echo '</div>';

                        echo '<div class="row detail border-bottom py-2">';
                        echo '<div class="col-sm-3"><strong>Name:</strong></div>';
                        echo '<div class="col-sm-9">' . htmlspecialchars($medicineRow['name']) . '</div>';
                        echo '</div>';

                        echo '<div class="row detail border-bottom py-2">';
                        echo '<div class="col-sm-3"><strong>Details:</strong></div>';
                        echo '<div class="col-sm-9">' . nl2br(htmlspecialchars($medicineRow['medicine_detail'])) . '</div>';
                        echo '</div>';

                        echo '<div class="row detail border-bottom py-2">';
                        echo '<div class="col-sm-3"><strong>Price:</strong></div>';
                        echo '<div class="col-sm-9">RM ' . number_format($medicineRow['price'], 2) . '</div>';
                        echo '</div>';

                        echo "</div>";
                        echo "<div class='modal-footer'>";
                        echo "<button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";

                        // Table Row
                        echo "<tr>";
                        echo "<td>" . $medicineRow["Medicine_ID"] . "</td>";
                        echo "<td>" . htmlspecialchars($medicineRow["name"]) . "</td>";
                        echo "<td>" . (strlen($medicineRow["medicine_detail"]) > 50 ? 
                              htmlspecialchars(substr($medicineRow["medicine_detail"], 0, 50)) . "..." : 
                              htmlspecialchars($medicineRow["medicine_detail"])) . "</td>";
                        echo "<td>RM " . number_format($medicineRow["price"], 2) . "</td>";
                        echo "<td>";
                        echo "<button type='button' class='btn btn-info btn-sm me-1' data-bs-toggle='modal' data-bs-target='#medicineDetailsModal_" . $medicineRow['Medicine_ID'] . "' title='View Details'><i class='ri-eye-line'></i></button>";
                        echo "<button type='button' class='btn btn-warning btn-sm me-1 edit-btn' 
                                data-id='" . $medicineRow['Medicine_ID'] . "'
                                data-name='" . htmlspecialchars($medicineRow['name']) . "'
                                data-detail='" . htmlspecialchars($medicineRow['medicine_detail']) . "'
                                data-price='" . $medicineRow['price'] . "' title='Edit'>
                                <i class='ri-edit-line'></i>
                              </button>";
                        echo "<a href='medicine.php?delete=" . $medicineRow['Medicine_ID'] . "' 
                               class='btn btn-danger btn-sm' 
                               onclick='return confirm(\"Are you sure you want to delete this medicine?\")' title='Delete'>
                                <i class='ri-delete-bin-line'></i>
                              </a>";
                        echo "</td>";
                        echo "</tr>";
                      }
                    } else {
                      echo "<tr><td colspan='5'>No medicines found</td></tr>";
                    }
                  ?>
                  
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- Add Medicine Modal -->
  <div class="modal fade" id="addMedicineModal" tabindex="-1" aria-labelledby="addMedicineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addMedicineModalLabel">Add New Medicine</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="POST">
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="name" class="form-label">Medicine Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
              </div>
              <div class="col-md-6">
                <label for="price" class="form-label">Price (RM)</label>
                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required>
              </div>
              <div class="col-12">
                <label for="medicine_detail" class="form-label">Medicine Details</label>
                <textarea class="form-control" id="medicine_detail" name="medicine_detail" rows="4" required placeholder="Enter medicine details, usage, indications, etc."></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" name="add_medicine" class="btn btn-primary">Add Medicine</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Medicine Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="editModalLabel">Edit Medicine</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form method="POST">
                  <div class="modal-body">
                      <input type="hidden" id="edit_medicine_id" name="medicine_id">
                      <div class="row g-3">
                          <div class="col-md-6">
                              <label for="edit_name" class="form-label">Medicine Name</label>
                              <input type="text" class="form-control" id="edit_name" name="name" required>
                          </div>
                          <div class="col-md-6">
                              <label for="edit_price" class="form-label">Price (RM)</label>
                              <input type="number" step="0.01" min="0" class="form-control" id="edit_price" name="price" required>
                          </div>
                          <div class="col-12">
                              <label for="edit_medicine_detail" class="form-label">Medicine Details</label>
                              <textarea class="form-control" id="edit_medicine_detail" name="medicine_detail" rows="4" required></textarea>
                          </div>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="submit" name="edit_medicine" class="btn btn-primary">Save changes</button>
                  </div>
              </form>
          </div>
      </div>
  </div>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script>
    function confirmLogout() {
        return confirm("Are you sure you want to log out?");
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                const medicineId = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const detail = this.getAttribute('data-detail');
                const price = this.getAttribute('data-price');
                
                document.getElementById('edit_medicine_id').value = medicineId;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_medicine_detail').value = detail;
                document.getElementById('edit_price').value = price;
                
                const editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            });
        });
    });
  </script>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>