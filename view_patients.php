<?php
require_once 'db_connect.php';
includeHeader('View Patients');

// Handle delete request
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
        $stmt->execute([$_GET['delete']]);
        $success = "Patient deleted successfully!";
    } catch(PDOException $e) {
        $error = "Error deleting patient: " . $e->getMessage();
    }
}

// Fetch all patients
try {
    $stmt = $pdo->query("SELECT * FROM patients ORDER BY last_name ASC");
    $patients = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching patients: " . $e->getMessage();
}
?>

<style>
/* ===== MEDICARE DESIGN SYSTEM ===== */

.page-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    padding: 40px;
    border-radius: 20px;
    color: white;
    margin-bottom: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.page-header h1 {
    font-weight: 600;
    margin: 0;
}

.glass-card {
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    overflow: hidden;
}

.card-header-modern {
    background: linear-gradient(135deg, #667eea, #764ba2);
    padding: 20px 25px;
    color: white;
}

.btn-gold {
    background: #ffd700;
    color: #2c3e50;
    border: none;
    font-weight: 500;
    border-radius: 10px;
    transition: 0.3s ease;
}

.btn-gold:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}

.table-modern {
    margin: 0;
}

.table-modern thead {
    background: #f8f9fa;
}

.table-modern th {
    font-weight: 600;
    color: #2c3e50;
}

.table-modern tbody tr {
    transition: 0.2s ease;
}

.table-modern tbody tr:hover {
    background-color: rgba(102,126,234,0.08);
    transform: scale(1.01);
}

.action-buttons .btn {
    border-radius: 8px;
    transition: 0.2s ease;
}

.action-buttons .btn:hover {
    transform: translateY(-2px);
}
</style>

<div class="page-header">
    <h1>Manage Patients</h1>
    <p class="mb-0">View, edit and manage registered patients.</p>
</div>

<?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
        <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="glass-card">

    <div class="card-header-modern d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Patients List</h5>
        <a href="add_patient.php" class="btn btn-gold btn-sm">
            <i class="fas fa-plus"></i> Add New Patient
        </a>
    </div>

    <div class="p-4">

        <?php if (empty($patients)): ?>
            <div class="text-center py-5">
                <h5 class="text-muted">
                    No patients found. Click "Add New Patient" to create one.
                </h5>
            </div>
        <?php else: ?>

        <div class="table-responsive">
            <table class="table table-modern align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Birth Date</th>
                        <th>Gender</th>
                        <th>Contact Number</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($patients as $patient): ?>
                    <tr>

                        <td>#<?php echo $patient['patient_id']; ?></td>

                        <td>
                            <strong>
                                <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                            </strong>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient['birth_date'] ?? 'N/A'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient['gender'] ?? 'N/A'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient['contact_number'] ?? 'N/A'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient['address'] ?? 'N/A'); ?>
                        </td>

                        <td class="action-buttons">
                            <a href="edit_patient.php?id=<?php echo $patient['patient_id']; ?>" 
                               class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>

                            <a href="?delete=<?php echo $patient['patient_id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this patient? This will affect related appointments.')">
                                <i class="fas fa-trash"></i>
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