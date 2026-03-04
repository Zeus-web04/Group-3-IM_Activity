<?php
require_once 'db_connect.php';
includeHeader('View Doctors');

// Handle delete request
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM doctors WHERE doctor_id = ?");
        $stmt->execute([$_GET['delete']]);
        $success = "Doctor deleted successfully!";
    } catch(PDOException $e) {
        $error = "Error deleting doctor: " . $e->getMessage();
    }
}

// Fetch all doctors
try {
    $stmt = $pdo->query("SELECT * FROM doctors ORDER BY last_name ASC");
    $doctors = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching doctors: " . $e->getMessage();
}
?>

<style>
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px;
    border-radius: 20px;
    color: white;
    margin-bottom: 30px;
}

.page-header h1 {
    font-weight: 700;
    margin-bottom: 5px;
}

.custom-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    overflow: hidden;
}

.custom-card .card-header {
    background: white;
    border-bottom: 1px solid #f1f1f1;
    padding: 20px 25px;
}

.custom-card .card-header h5 {
    font-weight: 600;
    color: #2c3e50;
}

.btn-gradient {
    background: #ffd700;
    color: #2c3e50;
    font-weight: 600;
    border-radius: 30px;
    padding: 8px 18px;
    border: none;
    transition: all 0.3s ease;
}

.btn-gradient:hover {
    background: white;
    color: #667eea;
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}

.table-modern thead {
    background: #f8f9fa;
}

.table-modern th {
    border: none;
    font-weight: 600;
    color: #2c3e50;
}

.table-modern td {
    vertical-align: middle;
}

.action-buttons .btn {
    border-radius: 30px;
    padding: 5px 12px;
    font-size: 13px;
    font-weight: 500;
}

.btn-edit {
    background: rgba(102,126,234,0.1);
    color: #667eea;
    border: none;
}

.btn-edit:hover {
    background: #667eea;
    color: white;
}

.btn-delete {
    background: rgba(231,76,60,0.1);
    color: #e74c3c;
    border: none;
}

.btn-delete:hover {
    background: #e74c3c;
    color: white;
}

.alert {
    border-radius: 15px;
}
</style>

<div class="page-header">
    <h1><i class="fas fa-user-md me-2"></i>Manage Doctors</h1>
    <p class="mb-0">View, edit and manage hospital doctor records</p>
</div>

<?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card custom-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Doctors List</h5>
        <a href="add_doctor.php" class="btn btn-gradient">
            <i class="fas fa-plus me-1"></i> Add New Doctor
        </a>
    </div>

    <div class="card-body">
        <?php if (empty($doctors)): ?>
            <div class="text-center py-5">
                <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-0">No doctors found. Click "Add New Doctor" to create one.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-modern table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Specialization</th>
                            <th>Contact Number</th>
                            <th>Email</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($doctors as $doctor): ?>
                        <tr>
                            <td><?php echo $doctor['doctor_id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($doctor['specialization'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($doctor['contact_number'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($doctor['email'] ?? 'N/A'); ?></td>
                            <td class="action-buttons text-center">
                                <a href="edit_doctor.php?id=<?php echo $doctor['doctor_id']; ?>" 
                                   class="btn btn-sm btn-edit">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <a href="?delete=<?php echo $doctor['doctor_id']; ?>" 
                                   class="btn btn-sm btn-delete"
                                   onclick="return confirm('Are you sure you want to delete this doctor? This will affect related appointments.')">
                                    <i class="fas fa-trash me-1"></i>Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php includeFooter(); ?>