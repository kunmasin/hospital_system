<?php
session_start();
include('config.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../hospital system/login.php");
    exit;
}

// Check role access
if (strtolower($_SESSION['role']) !== 'admin') {
    echo "<script>alert('Access denied. Only admin can access this function.'); window.location.href='login.php';</script>";
    exit;
}

// --- INITIAL DATA FETCH (Doctor Info & Patients List) ---
$status_message = null;


// --- FORM SUBMISSION LOGIC ---
$sql = "SELECT info_details, target_audience, info_date FROM info ORDER BY info_date DESC";
$info_list = [];
if ($stmt = $conn->prepare($sql)) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $info_list[] = $row;
    }
    $stmt->close();
} else {
    $status_message = [
        'type' => 'error',
        'text' => 'Database error preparing statement: ' . $conn->error
    ];
}
$sn = 0;    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Report - Hospital Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <style>
        /* Custom styles to ensure full-height viewports */
        :root { font-family: 'Inter', sans-serif; }
        .page-content { min-height: calc(100vh - 64px); }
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
            <div class="text-2xl font-bold text-blue-700 cursor-pointer">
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

    <section id="make-report-page" class="page active">
        <div class="dashboard-layout flex">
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

            <div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto flex-1 p-4 md:p-8">
                <div class="">
                    <h3 class="text-2xl font-bold text-blue-700 mb-6">General Messages</h3>
                    
                    <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S/N</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Target Audience</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Sent</th>

                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (count($info_list) > 0): ?>
                            <?php foreach ($info_list as $info): 
                                // Logic to determine status tag color
                                $sn ++;

                                $status_text = htmlspecialchars($info['info_details']);
                                $status_color = 'bg-gray-100 text-gray-800'; // Default
                                if (strpos(strtolower($status_text), 'active') !== false) {
                                    $status_color = 'bg-green-100 text-green-800';
                                } elseif (strpos(strtolower($status_text), 'discharge') !== false) {
                                    $status_color = 'bg-yellow-100 text-yellow-800';
                                } elseif (strpos(strtolower($status_text), 'new') !== false) {
                                    $status_color = 'bg-blue-100 text-blue-800';
                                }
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($sn); ?></td>
                                <td class="px-6 py-4">
                                    <textarea readonly class="px-2 bg-blue-100 text-blue-800 w-full report-textarea border border-blue-200 rounded-md p-2" rows="5">
<?php echo htmlspecialchars($info['info_details']); ?>
                                    </textarea>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($info['target_audience']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($info['info_date']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">No message  available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </section>
</body>
</html>