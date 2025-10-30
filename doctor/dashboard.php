<?php
session_start();
// Assumes 'config.php' establishes $conn for database connection
// e.g., $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
include ('config.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../hospital system/login.php");
    exit;
}

// Check role access (if this page is for doctor)
if (strtolower($_SESSION['role']) !== 'doctor') {
    echo "<script>alert('Access denied. Only doctors can view this page.'); window.location.href='login.php';</script>";
    exit;
}

// --- BACKEND LOGIC FOR DOCTOR DASHBOARD ---

$doctor_id = $_SESSION['user_id'];
$total_patients = 0;
$all_appointments = 0;
$total_reports = 0;
$recent_patients = [];
$error_message = null;

// Ensure database connection is available
if (!isset($conn) || $conn->connect_error) {
    $error_message = "Database connection failed: " . ($conn->connect_error ?? 'Check config.php');
} else {

    // 1. Get Total Patients assigned to this Doctor
    // Assumes a 'patients' table with a 'doctor_id' foreign key
    $sql_patients = "SELECT COUNT(id) AS total_patients FROM users WHERE assigned_doctor_id = ?";
    if ($stmt_patients = $conn->prepare($sql_patients)) {
        $stmt_patients->bind_param("i", $doctor_id);
        $stmt_patients->execute();
        $result_patients = $stmt_patients->get_result();
        if ($row_patients = $result_patients->fetch_assoc()) {
            $total_patients = $row_patients['total_patients'];
        }
        $stmt_patients->close();
    } else {
        $error_message = "Error fetching patient count: " . $conn->error;
    }

    // 2. Get All Appointments for this Doctor
    // Assumes an 'appointments' table with 'doctor_id' and 'status' fields
    $sql_appointments = "SELECT COUNT(appointment_id) FROM appointments WHERE doctor_id = ?";
    if ($stmt_appointments = $conn->prepare($sql_appointments)) {
        $stmt_appointments->bind_param("i", $doctor_id);
        $stmt_appointments->execute();
        $result_appointments = $stmt_appointments->get_result();
        if ($row_appointments = $result_appointments->fetch_assoc()) {
            $all_appointments = $row_appointments['COUNT(appointment_id)'];
        }
        $stmt_appointments->close();
    } else {
        $error_message = "Error fetching appointment count: " . $conn->error;
    }

    // 2. Get Pending Appointments for this Doctor
    // Assumes an 'appointments' table with 'doctor_id' and 'status' fields
    $sql_reports = "SELECT COUNT(id) AS total_reports FROM reports WHERE doctor_id = ?";
    if ($stmt_reports = $conn->prepare($sql_reports)) {
        $stmt_reports->bind_param("i", $doctor_id);
        $stmt_reports->execute();
        $result_reports = $stmt_reports->get_result();
        if ($row_reports = $result_reports->fetch_assoc()) {
            $total_reports = $row_reports['total_reports'];
        }
        $stmt_reports->close();
    } else {
        $error_message = "Error fetching report count: " . $conn->error;
    }
    
    // 3. Get Recent Patient Activity (last 5, for display)
    // Joins 'patients' and 'users' (for doctor name) tables. Adjust table/column names as needed.
    // NOTE: For 'Status', I'm using an example column 'treatment_status' from the patients table. You may need to adapt this.
    $sql_recent = "SELECT p.patient_name, p.admission_date, p.treatment_status, u.name AS doctor_name 
                   FROM patients p 
                   JOIN users u ON p.assigned_doctor_id = u.user_id 
                   WHERE p.assigned_doctor_id = ? 
                   ORDER BY p.admission_date DESC 
                   LIMIT 5";

    if ($stmt_recent = $conn->prepare($sql_recent)) {
        $stmt_recent->bind_param("i", $doctor_id);
        $stmt_recent->execute();
        $result_recent = $stmt_recent->get_result();
        while ($row = $result_recent->fetch_assoc()) {
            $recent_patients[] = $row;
        }
        $stmt_recent->close();
    } else {
        $error_message = "Error fetching recent patients: " . $conn->error;
    }
    
    // NOTE: Close connection if it was opened just for this script, 
    // otherwise keep it open if needed by other included scripts.
    // $conn->close();
}


// --- ERROR HANDLING & DISPLAY ---
if ($error_message) {
    // Optionally display a persistent error message on the page
    // echo "<div class='p-4 bg-red-100 text-red-700'>Database Error: {$error_message}</div>";
}

// --- END OF BACKEND LOGIC ---
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - Hospital Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <style>
        /* Custom styles to ensure full-height viewports */
        :root { font-family: 'Inter', sans-serif; }
        .page-content { min-height: calc(100vh - 64px); } /* Assuming header is 64px tall */
        .page { display: none; }
        .page.active { display: block; }
        .dashboard-layout { min-height: 100vh; }
        .logo{
            width: 50%;
            height: auto;
            margin-left: -30%;
        }

    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <header class="bg-white shadow-md sticky top-0 z-10">
        <nav class="max-w-7xl mx-auto h-16 flex items-center justify-between">
            <div class="text-2xl d-flex font-bold text-blue-700 cursor-pointer">
            <img src="../logo.png" class="logo" alt="Logo">    
            </div>
            <div class="flex items-center space-x-4">
                <button id="dashboard-nav-btn" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300 shadow-md">
                    Dashboard
                </button>
                <button id="logout-btn" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 shadow-md">
                    <a href="../logout.php">Logout</a>
                </button>
            </div>
        </nav>
    </header>

    <section id="dashboard-page" class="page active">
        <div class="dashboard-layout flex">
            <aside id="sidebar" class="w-64 bg-gray-800 text-white p-6 md:block flex-shrink-0">

                <div class="text-xl font-bold mb-8">Doctor Tools</div>
                <nav class="space-y-3">
                    <a href="dashboard.php" class="block px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700  transition duration-200">📊 Overview</a>
                    <a href="doctors_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👨‍⚕️ Doctors</a>
                    <a href="patient_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👤 Patients</a>
                    <a href="all_appointments.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🗓️ Appointments</a>
                    <a href="make_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📄 Make Reports</a>
                    <a href="all_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📄 View Reports</a>
                    <a href="view_info.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🔍 View Info</a>

                </nav>
            </aside>

            <div class="flex-1 p-4 md:p-8">
                <?php if ($error_message): ?>
                    <div class="p-4 bg-red-100 text-red-700 rounded-lg mb-6 shadow-md">
                        <strong>Error:</strong> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <h2 class="text-3xl font-bold text-gray-900 mb-6">Welcome, Doctor <?php echo htmlspecialchars($_SESSION['name']); ?></h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-500">
                        <p class="text-sm font-medium text-gray-500">My Total Patients</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo $total_patients; ?></p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-yellow-500">
                        <p class="text-sm font-medium text-gray-500">All Appointments</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo $all_appointments; ?></p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-700">
                        <p class="text-sm font-medium text-gray-500">All Reports</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo $total_reports; ?></p>
                    </div>
                    
                    </div>

                <div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto">
                                        <span class="mb-4">The Time and Date is <?php echo date('H:i:A D-M-Y '); ?></span>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Recent Patient Activity (Assigned to You)</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admitted On</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (count($recent_patients) > 0): ?>
                                <?php foreach ($recent_patients as $patient): 
                                    // Simple logic to determine status tag color
                                    $status_color = 'bg-gray-100 text-gray-800';
                                    if (strpos(strtolower($patient['treatment_status']), 'active') !== false) {
                                        $status_color = 'bg-green-100 text-green-800';
                                    } elseif (strpos(strtolower($patient['treatment_status']), 'awaiting') !== false) {
                                        $status_color = 'bg-yellow-100 text-yellow-800';
                                    } elseif (strpos(strtolower($patient['treatment_status']), 'new') !== false) {
                                        $status_color = 'bg-blue-100 text-blue-800';
                                    }
                                ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($patient['patient_name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($patient['doctor_name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($patient['admission_date']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_color; ?>">
                                            <?php echo htmlspecialchars($patient['treatment_status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">No recent patients assigned to you.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Note: The original HTML had an onclick="showPage('dashboard')" but only the dashboard page exists.
        // I've removed the redundant JS function and kept the navigation elements purely for structure/links.
        function handleLogout() {
            // This button uses an <a> tag pointing to logout.php, so the JS function isn't strictly needed unless you want a confirmation dialog.
            console.log("Logging out...");
        }
    </script>
</body>
</html>