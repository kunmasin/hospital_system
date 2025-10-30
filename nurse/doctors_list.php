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

// Check role access (if this page is for a doctor to view other doctors, access is granted)
if (strtolower($_SESSION['role']) !== 'nurse') {
    echo "<script>alert('Access denied. Only nurse can view this page.'); window.location.href='login.php';</script>";
    exit;
}

// --- BACKEND LOGIC FOR DOCTOR LIST ---

$doctors_list = [];
$error_message = null;

// Ensure database connection is available
if (!isset($conn) || $conn->connect_error) {
    $error_message = "Database connection failed: " . ($conn->connect_error ?? 'Check config.php');
} else {

    // SQL to fetch all users with the role 'doctor'
    // Assumes a 'users' table with 'user_id', 'name', 'role', and 'phoneNumber'/'specialty'/'status' columns
    $sql = "SELECT id, name, phoneNumber, department, status FROM users WHERE role = 'doctor' ORDER BY name ASC";
    
    // Prepare and execute the query
    if ($stmt = $conn->prepare($sql)) {
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Fetch all doctor records
        while ($row = $result->fetch_assoc()) {
            $doctors_list[] = $row;
        }
        $stmt->close();
    } else {
        $error_message = "Error fetching doctor list: " . $conn->error;
    }
    
    // NOTE: If you are done with the database, you can close the connection here
    // $conn->close();
}
$sn = 0;
// --- END OF BACKEND LOGIC ---
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor List - Hospital Management System</title>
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
                    <a href="doctors_list.php" class="block px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 transition duration-200">👨‍⚕️ Doctors</a>
                    <a href="patient_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👤 Patients</a>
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
                
                <h3 class="text-xl font-semibold text-gray-900 mb-4">List of Doctors</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S/N</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                       <?php if (count($doctors_list) > 0): ?>
                            <?php foreach ($doctors_list as $doctor): 
                            $sn ++;
                                // Simple logic to determine status tag color
                                $status_text = htmlspecialchars($doctor['status']);
                                $status_color = 'bg-gray-100 text-gray-800'; // Default
                                if (strtolower($status_text) == 'active' || strtolower($status_text) == 'available') {
                                    $status_color = 'bg-green-100 text-green-800';
                                } elseif (strtolower($status_text) == 'on leave' || strtolower($status_text) == 'absent') {
                                    $status_color = 'bg-red-100 text-red-800';
                                } elseif (strtolower($status_text) == 'busy') {
                                    $status_color = 'bg-yellow-100 text-yellow-800';
                                }
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($sn); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($doctor['name']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($doctor['id']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($doctor['phoneNumber']); ?></td>
                                <!--<td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_color; ?>">
                                        <?php echo $status_text; ?>
                                    </span>
                                </td>-->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($doctor['department']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">No doctors found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</body>
</html>