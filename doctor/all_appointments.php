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

// Check role access (ensure only doctors can view this page)
if (strtolower($_SESSION['role']) !== 'doctor') {
    echo "<script>alert('Access denied. Only doctors can view this page.'); window.location.href='login.php';</script>";
    exit;
}

// --- BACKEND LOGIC FOR APPOINTMENTS ---

$doctor_id = $_SESSION['user_id'];
$appointments_list = [];
$error_message = null;

// Ensure database connection is available
if (!isset($conn) || $conn->connect_error) {
    $error_message = "Database connection failed: " . ($conn->connect_error ?? 'Check config.php');
} else {
    // SQL to fetch all appointments scheduled for the logged-in doctor.
    // Joins 'appointments' table with the 'patients' table to get the patient's name.
    // Assumes:
    // 1. 'appointments' table has: 'doctor_id', 'patient_id', 'title', 'appointment_date', 'status'.
    // 2. 'patients' table has: 'patient_id', 'patient_name'.
    $sql = "SELECT title, patient_name, appointment_date, statuses 
            FROM appointments 
            WHERE doctor_id = ? 
            ORDER BY appointment_date ASC";
    
    if ($stmt = $conn->prepare($sql)) {
        // Bind the current doctor's ID to the query
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Fetch all appointment records
        while ($row = $result->fetch_assoc()) {
            $appointments_list[] = $row;
        }
        $stmt->close();
    } else {
        $error_message = "Error fetching appointment list: " . $conn->error;
    }
}

$sn = 0;
// --- END OF BACKEND LOGIC ---
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments Schedule - Hospital Management System</title>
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
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="text-2xl d-flex font-bold text-blue-700 cursor-pointer">
            <img src="../logo.png" class="logo" alt="Logo">    
            </div>
            <div class="flex items-center space-x-4">
                <a href="dashboard.php" id="dashboard-nav-btn" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300 shadow-md">
                    Dashboard
                </a>
                <a href="../logout.php" id="logout-btn" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 shadow-md">
                    Logout
                </a>
            </div>
        </nav>
    </header>

    <section id="dashboard-page" class="page active">
        <div class="dashboard-layout flex">
            <aside id="sidebar" class="w-64 bg-gray-800 text-white p-6 md:block flex-shrink-0">
                <div class="text-xl font-bold mb-8">Doctor Tools</div>
                <nav class="space-y-3">
                   <a href="dashboard.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700  transition duration-200">📊 Overview</a>
                    <a href="doctors_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👨‍⚕️ Doctors</a>
                    <a href="patient_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👤 Patients</a>
                    <a href="all_appointments.php" class="block px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 transition duration-200">🗓️ Appointments</a>
                    <a href="make_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📄 Make Reports</a>
                    <a href="all_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📄 View Reports</a>
                    <a href="view_info.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🔍 View Info</a>
                </nav>
            </aside>

            <div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto flex-1 p-4 md:p-8">
                <?php if ($error_message): ?>
                    <div class="p-4 bg-red-100 text-red-700 rounded-lg mb-6 shadow-md">
                        <strong>Error:</strong> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Appointments Schedule for Dr. <?php echo htmlspecialchars($_SESSION['name']); ?></h3>
                <button class="bg-blue-600 p-2 text-white rounded-lg"><a href="create_schedule.php">Schedule Appointment</a></button>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S/N</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (count($appointments_list) > 0): ?>
                            <?php foreach ($appointments_list as $appointment): 
                                $sn++;
                                // Logic to determine status tag color
                                $status_text = htmlspecialchars($appointment['statuses']);
                                $status_color = 'bg-gray-100 text-gray-800'; // Default
                                if (strtolower($status_text) == 'in progress' || strtolower($status_text) == 'confirmed') {
                                    $status_color = 'bg-green-100 text-green-800';
                                } elseif (strtolower($status_text) == 'pending') {
                                    $status_color = 'bg-yellow-100 text-yellow-800';
                                } elseif (strtolower($status_text) == 'done' || strtolower($status_text) == 'completed') {
                                    $status_color = 'bg-blue-100 text-blue-800';
                                } elseif (strtolower($status_text) == 'cancelled') {
                                    $status_color = 'bg-red-100 text-red-800';
                                }
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($sn); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($appointment['title']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_color; ?>">
                                        <?php echo $status_text; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">You have no appointments scheduled.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</body>
</html>