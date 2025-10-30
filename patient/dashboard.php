<?php
session_start();
include('config.php'); // Ensure $conn (mysqli connection) is defined inside

// --- AUTHENTICATION & ROLE CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: ../hospital system/login.php");
    exit;
}

if (strtolower($_SESSION['role']) !== 'patient') {
    echo "<script>alert('Access denied. Only patients can view this page.'); window.location.href='login.php';</script>";
    exit;
}

// --- BACKEND LOGIC FOR PATIENT DASHBOARD ---
$patient_id = $_SESSION['user_id'];
$patient_name = $_SESSION['name'] ?? '';
$all_appointments = 0;
$error_message = null;

// Ensure database connection is available
if (!isset($conn) || $conn->connect_error) {
    $error_message = "Database connection failed: " . ($conn->connect_error ?? 'Check config.php');
} else {
    // Fetch total number of appointments for this patient
    $sql_appointments = "SELECT COUNT(id) AS all_appointments FROM appointments WHERE patient_name = ?";
    if ($stmt_appointments = $conn->prepare($sql_appointments)) {
        $stmt_appointments->bind_param("s", $patient_name);
        $stmt_appointments->execute();
        $result = $stmt_appointments->get_result();

        if ($row = $result->fetch_assoc()) {
            $all_appointments = $row['all_appointments'];
        }

        $stmt_appointments->close();
    } else {
        $error_message = "Error fetching appointment count: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard | HealthSync Hospital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <style>
        :root { font-family: 'Inter', sans-serif; }
        .page-content { min-height: calc(100vh - 64px); }
        .dashboard-layout { min-height: 100vh; }
        .logo {
            width: 50%;
            height: auto;
            margin-left: -30%;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Header / Navigation -->
    <header class="bg-white shadow-md sticky top-0 z-10">
        <nav class="max-w-7xl mx-auto h-16 flex items-center justify-between px-4">
            <div class="flex items-center space-x-2 font-bold text-blue-700 cursor-pointer">
                <img src="../logo.png" class="logo" alt="Logo">
            </div>
            <div class="flex items-center space-x-4">
                <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300 shadow-md" onclick="showPage('dashboard')">
                    Dashboard
                </button>
                <button class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 shadow-md" onclick="handleLogout()">
                    Logout
                </button>
            </div>
        </nav>
    </header>

    <!-- DASHBOARD PAGE -->
    <section id="dashboard-page" class="page active">
        <div class="dashboard-layout flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-gray-800 text-white p-6 flex-shrink-0 hidden md:block">
                <div class="text-xl font-bold mb-8">Patient Tools</div>
                <nav class="space-y-3">
                    <a href="dashboard.php" class="block px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 transition">📊 Overview</a>
                    <a href="all_appointments.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition">🗓️ Appointments</a>
                    <a href="all_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition">📄 Reports</a>
                    <a href="view_info.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition">🔍 General Info</a>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-4 md:p-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">
                    Welcome, <?php echo htmlspecialchars($patient_name); ?>
                </h2>

                <!-- Stats -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
                        <p class="text-sm font-medium text-gray-500">Current Day</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo htmlspecialchars(date('l')); ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-yellow-500">
                        <p class="text-sm font-medium text-gray-500">All Appointments</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo htmlspecialchars($all_appointments); ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500">
                        <p class="text-sm font-medium text-gray-500">Current Time</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo htmlspecialchars(date('h:i A')); ?></p>
                    </div>
                </div>

                <!-- Recent Activity Table -->
                <div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Recent Patient Activity</h3>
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
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">John Doe</td>
                                <td class="px-6 py-4 text-sm text-gray-500">Dr. Smith</td>
                                <td class="px-6 py-4 text-sm text-gray-500">2025-10-20</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Awaiting Discharge</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">Jane Foster</td>
                                <td class="px-6 py-4 text-sm text-gray-500">Dr. Chen</td>
                                <td class="px-6 py-4 text-sm text-gray-500">2025-10-22</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800">Active Treatment</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">Robert Green</td>
                                <td class="px-6 py-4 text-sm text-gray-500">Dr. Smith</td>
                                <td class="px-6 py-4 text-sm text-gray-500">2025-10-23</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-blue-100 text-blue-800">New Admission</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </section>

    <script>
        function handleLogout() {
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = "../logout.php";
            }
        }

        function showPage(page) {
            document.querySelectorAll('.page').forEach(el => el.classList.remove('active'));
            document.getElementById(`${page}-page`).classList.add('active');
        }
    </script>
</body>
</html>
