<?php
require_once 'db_connect.php';
includeHeader('View Appointments');

// Handle delete request
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM appointments WHERE appointment_id = ?");
        $stmt->execute([$_GET['delete']]);
        $success = "Appointment deleted successfully!";
    } catch(PDOException $e) {
        $error = "Error deleting appointment: " . $e->getMessage();
    }
}

// Build query
$query = "
    SELECT a.*, 
           d.first_name AS doctor_first, d.last_name AS doctor_last, d.specialization,
           p.first_name AS patient_first, p.last_name AS patient_last
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.doctor_id
    JOIN patients p ON a.patient_id = p.patient_id
";

$params = [];
$conditions = [];

// Filter by today
if (isset($_GET['today'])) {
    $conditions[] = "DATE(a.appointment_date) = CURDATE()";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY a.appointment_date DESC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $appointments = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching appointments: " . $e->getMessage();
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
    background: rgba(255,255,255,0.9);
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

.btn-soft {
    border-radius: 10px;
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

.badge-modern {
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 500;
}

.badge-past { background: #6c757d; }
.badge-ongoing { background: #ffc107; color:#000; }
.badge-upcoming { background: #667eea; }

.action-buttons .btn {
    border-radius: 8px;
    transition: 0.2s ease;
}

.action-buttons .btn:hover {
    transform: translateY(-2px);
}
</style>

<div class="page-header">
    <h1>Manage Appointments</h1>
    <p class="mb-0">View, manage and schedule patient appointments efficiently.</p>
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
        <h5 class="mb-0">Appointments List</h5>
        <div>
            <a href="?today=1" class="btn btn-info btn-sm btn-soft me-2">Today's</a>
            <a href="view_appointments.php" class="btn btn-light btn-sm btn-soft me-2">All</a>
            <a href="add_appointment.php" class="btn btn-gold btn-sm">
                <i class="fas fa-plus"></i> Schedule
            </a>
        </div>
    </div>

    <div class="p-4">

        <?php if (empty($appointments)): ?>
            <div class="text-center py-5">
                <h5 class="text-muted">No appointments found.</h5>
            </div>
        <?php else: ?>

        <div class="table-responsive">
            <table class="table table-modern align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date & Time</th>
                        <th>Doctor</th>
                        <th>Patient</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                    <tr>

                        <td>#<?php echo $appointment['appointment_id']; ?></td>

                        <td>
                            <?php echo date('M d, Y h:i A', strtotime($appointment['appointment_date'])); ?>
                        </td>

                        <td>
                            <strong>
                                <?php echo htmlspecialchars($appointment['doctor_first'] . ' ' . $appointment['doctor_last']); ?>
                            </strong>
                            <br>
                            <small class="text-muted">
                                <?php echo htmlspecialchars($appointment['specialization'] ?? ''); ?>
                            </small>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($appointment['patient_first'] . ' ' . $appointment['patient_last']); ?>
                        </td>

                        <td>
                            <?php
                            $today = date('Y-m-d H:i:s');
                            $appDateTime = $appointment['appointment_date'];

                            if ($appDateTime < $today) {
                                echo '<span class="badge badge-modern badge-past">Past</span>';
                            } elseif ($appDateTime >= $today && $appDateTime <= date('Y-m-d H:i:s', strtotime('+1 hour'))) {
                                echo '<span class="badge badge-modern badge-ongoing">Ongoing</span>';
                            } else {
                                echo '<span class="badge badge-modern badge-upcoming">Upcoming</span>';
                            }
                            ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(substr($appointment['notes'] ?? '', 0, 50)) . (strlen($appointment['notes'] ?? '') > 50 ? '...' : ''); ?>
                        </td>

                        <td class="action-buttons">
                            <a href="edit_appointment.php?id=<?php echo $appointment['appointment_id']; ?>" 
                               class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>

                            <a href="?delete=<?php echo $appointment['appointment_id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this appointment?')">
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