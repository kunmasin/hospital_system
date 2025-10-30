<?php
session_start();
include('config.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../hospital system/login.php");
    exit;
}

// Check role access (only nurse)
if (strtolower($_SESSION['role']) !== 'nurse') {
    echo "<script>alert('Access denied. Only nurses can view this page.'); window.location.href='login.php';</script>";
    exit;
}

// --- BACKEND LOGIC FOR PATIENT LIST ---
$patients_list = [];
$error_message = null;

if (!isset($conn) || $conn->connect_error) {
    $error_message = "Database connection failed: " . ($conn->connect_error ?? 'Check config.php');
} else {
    // Fetch all patients (users with role = 'patient') and their hospital info

    $sql = "
        SELECT 
            id AS user_id,
            name,
            email,
            created_at,
            department,
            created_at,
            status
        FROM users 
        WHERE role = 'patient'
        ORDER BY created_at DESC
    ";

    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $patients_list[] = $row;
        }
    } else {
        $error_message = "No patient records found.";
    }
}

$sn = 0;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient List - Hospital Management System</title>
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
                <button id="dashboard-nav-btn" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300 shadow-md">
                    Dashboard
                </button>
                <a href="../logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 shadow-md">
                    Logout
                </a>
            </div>
        </nav>
    </header>

    <section id="dashboard-page" class="page active">
        <div class="dashboard-layout flex">
            <aside id="sidebar" class="w-64 bg-gray-800 text-white p-6 md:block flex-shrink-0">
                <div class="text-xl font-bold mb-8">Nurse Tools</div>
                <nav class="space-y-3">
                    <a href="dashboard.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📊 Overview</a>
                    <a href="doctors_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👨‍⚕️ Doctors</a>
                    <a href="patient_list.php" class="block px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 transition duration-200">👤 Patients</a>
                    <a href="all_appointments.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🗓️ Appointments</a>
                    <a href="make_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📄 Make Reports</a>
                    <a href="all_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📄 View Reports</a>
                    <a href="view_info.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🔍 General Info</a>
                </nav>
            </aside>

            <div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto flex-1 p-4 md:p-8">
                <?php if ($error_message): ?>
                    <div class="p-4 bg-red-100 text-red-700 rounded-lg mb-6 shadow-md">
                        <strong>Error:</strong> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <h3 class="text-xl font-semibold text-gray-900 mb-4">List of all Patients</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S/N</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ward</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admitted On</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
    <?php if (count($patients_list) > 0): ?>
        <?php foreach ($patients_list as $patient): 
        $sn ++;
            $status_text = htmlspecialchars($patient['status'] ?? 'N/A');
            $status_color = 'bg-gray-100 text-gray-800'; // Default color

            if (strpos(strtolower($status_text), 'progress') !== false) {
                $status_color = 'bg-blue-100 text-blue-800';
            } elseif (strpos(strtolower($status_text), 'discharge') !== false) {
                $status_color = 'bg-green-100 text-green-800';
            } elseif (strpos(strtolower($status_text), 'critical') !== false) {
                $status_color = 'bg-red-100 text-red-800';
            }
        ?>
        <tr>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($sn); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                <?php echo htmlspecialchars($patient['name']); ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                <?php echo htmlspecialchars($patient['department'] ?? '—'); ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                <?php echo htmlspecialchars($patient['created_at'] ?? '—'); ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_color; ?>">
                    <?php echo $status_text; ?>
                </span>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">No patients found.</td>
        </tr>
    <?php endif; ?>
</tbody>

                </table>
            </div>
        </div>
    </section>
</body>
</html>