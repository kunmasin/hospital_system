<?php
session_start();
include('config.php');

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../hospital system/login.php");
    exit;
}

// Check role
if (strtolower($_SESSION['role']) !== 'admin') {
    echo "<script>alert('Access denied. Only admins can view this page.'); window.location.href='../hospital system/login.php';</script>";
    exit;
}

// Initialize variables
$total_patients = 0;
$total_doctors = 0;
$total_nurses = 0;
$total_reports = 0;
$recent_patients = [];
$error_message = null;

// Check connection
if (!isset($conn) || $conn->connect_error) {
    $error_message = "Database connection failed: " . ($conn->connect_error ?? 'Check config.php');
} else {

    // Total patients
    $sql_patients = "SELECT COUNT(id) AS total_patients FROM users WHERE role = 'patient'";
    $result = $conn->query($sql_patients);
    if ($result && $row = $result->fetch_assoc()) {
        $total_patients = $row['total_patients'];
    }

    // Total doctors
    $sql_doctors = "SELECT COUNT(id) AS total_doctors FROM users WHERE role = 'doctor'";
    $result = $conn->query($sql_doctors);
    if ($result && $row = $result->fetch_assoc()) {
        $total_doctors = $row['total_doctors'];
    }

    // Total nurses
    $sql_nurses = "SELECT COUNT(id) AS total_nurses FROM users WHERE role = 'nurse'";
    $result = $conn->query($sql_nurses);
    if ($result && $row = $result->fetch_assoc()) {
        $total_nurses = $row['total_nurses'];
    }

    // Total reports
    $sql_reports = "SELECT COUNT(id) AS total_reports FROM reports";
    $result = $conn->query($sql_reports);
    if ($result && $row = $result->fetch_assoc()) {
        $total_reports = $row['total_reports'];
    }

    // Recent patients
    $sql_recent = "SELECT p.patient_name, p.admission_date, p.treatment_status, u.name AS doctor_name 
                   FROM patients p
                   JOIN users u ON p.assigned_doctor_id = u.id
                   ORDER BY p.admission_date DESC
                   LIMIT 5";
    $result_recent = $conn->query($sql_recent);
    if ($result_recent) {
        while ($row = $result_recent->fetch_assoc()) {
            $recent_patients[] = $row;
        }
    } else {
        $error_message = "Error fetching recent patients: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <!-- Load Tailwind CSS -->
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
    <!-- Header / Navigation -->
    <header class="bg-white shadow-md sticky top-0 z-10">
        <nav class="max-w-7xl mx-auto h-16 flex items-center justify-between">
            <div class="text-2xl d-flex font-bold text-blue-700 cursor-pointer">
            <img src="../logo.png" class="logo" alt="">    
            </div>
            <div class="flex items-center space-x-4">
                <button id="dashboard-nav-btn" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300 shadow-md" onclick="showPage('dashboard')">
                    Dashboard
                </button>
                <a href="../logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 shadow-md">
                    Logout
                </a>
            </div>
        </nav>
    </header>

    <!-- 3. DASHBOARD PAGE -->
        <section id="dashboard-page" class="page.active" >
            <div class="dashboard-layout flex">
                <!-- Sidebar (Hidden on mobile, shown on desktop) -->
                <aside id="sidebar" class="w-64 bg-gray-800 text-white p-6 md:block flex-shrink-0">

                    <div class="text-xl font-bold mb-8">Admin Tools</div>
                    
                    <nav class="space-y-3">
                    <a href="dashboard.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📊 Overview</a>
                    <a href="doctors_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👨‍⚕️ Doctors</a>
                    <a href="patient_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👤 Patients</a>
                    <a href="all_appointments.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🗓️ Appointments</a>
                    <a href="info.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">ℹ️ Pass Info</a>
                    <a href="all_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📄 View Reports</a>
                    <a href="view_info.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🔍 View Info</a>
                    </nav>
                </aside>

                <!-- Main Content -->
                <div class="flex-1 p-4 md:p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Welcome, Admin <?php echo htmlspecialchars($_SESSION['name']) ;?></h2>
                    <span class="mb-4">The Time and Date is <?php echo date('H:i:A D-M-Y '); ?></span>


                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 mt-4">
                        <!-- Stat Card 1 -->
                        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-500">
                            <p class="text-sm font-medium text-gray-500">Total Patients</p>
                            <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo htmlspecialchars($total_patients);?></p>
                        </div>
                        <!-- Stat Card 2 -->
                        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
                            <p class="text-sm font-medium text-gray-500">Active Doctors</p>
                            <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo htmlspecialchars($total_doctors);?></p>
                            <button class="mt-2 bg-blue-600 p-2 rounded-md text-white"><a href="doctor_register.php">Register a Doctor</a></button>
                        </div>
                        <!-- Stat Card 3 -->
                        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-yellow-500">
                            <p class="text-sm font-medium text-gray-500">Total Nurses</p>
                            <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo htmlspecialchars($total_nurses);?></p>
                                <button class="mt-2 bg-blue-600 p-2 rounded-md text-white"><a href="nurse_register.php">Register a Nurse</a></button>
                        </div>
                        <!-- Stat Card 4 -->
                        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500">
                            <p class="text-sm font-medium text-gray-500">Total Reports</p>
                            <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php  echo htmlspecialchars($total_reports); ?></p>
                        </div>
                    </div>

                    <!-- Recent Patients Table (Responsive) -->
                    <div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto">
        <h3 class="text-xl font-semibold mb-4">Recent Patient Activity</h3>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Admitted On</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (count($recent_patients) > 0): ?>
                    <?php foreach ($recent_patients as $p): ?>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium"><?php echo htmlspecialchars($p['patient_name']); ?></td>
                            <td class="px-6 py-4 text-sm"><?php echo htmlspecialchars($p['doctor_name']); ?></td>
                            <td class="px-6 py-4 text-sm"><?php echo htmlspecialchars($p['admission_date']); ?></td>
                            <td class="px-6 py-4 text-sm"><?php echo htmlspecialchars($p['treatment_status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">No recent records.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
                </div>
            </div>
        </section>
</body>
</html>