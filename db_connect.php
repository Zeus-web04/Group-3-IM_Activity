<?php
// db_connect.php - Enhanced database connection
$host = 'localhost';
$dbname = 'im3_activity';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=localhost;port=4306;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Create a simple function for header includes
function includeHeader($title) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - MediCare System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            padding-top: 90px;
            background: linear-gradient(135deg, #eef2ff, #f8f9ff);
            font-family: 'Segoe UI', sans-serif;
        }

        .container {
            max-width: 1200px;
        }

        /* ===== MODERN NAVBAR ===== */

        .navbar {
            background: linear-gradient(135deg, #667eea, #764ba2);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 20px;
            color: white !important;
            letter-spacing: 0.5px;
        }

        .navbar-brand i {
            margin-right: 8px;
        }

        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            margin-left: 10px;
            transition: 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: #ffd700 !important;
            transform: translateY(-2px);
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0%;
            height: 2px;
            background: #ffd700;
            transition: 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .table td {
            vertical-align: middle;
        }

        .action-buttons {
            white-space: nowrap;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-hospital"></i> MediCare System
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-chart-line me-1"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="view_doctors.php">
                        <i class="fas fa-user-md me-1"></i> Doctors
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="view_patients.php">
                        <i class="fas fa-user-injured me-1"></i> Patients
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="view_appointments.php">
                        <i class="fas fa-calendar-check me-1"></i> Appointments
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<div class="container">
<?php
}

function includeFooter() {
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</body>
</html>
<?php
}
?>