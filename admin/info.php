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
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_report'])) {
    $target_audience = filter_input(INPUT_POST, 'target_audience', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $info_details = filter_input(INPUT_POST, 'info_details', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $info_date = date('Y-m-d H:i:s');

    // Get patient details

    if (empty($info_details) || empty($target_audience)) {
        $status_message = [
            'type' => 'error',
            'text' => 'Please fill in all required fields.'
        ];
    } else {
        $sql_insert = "INSERT INTO info (target_audience, info_details) VALUES (?, ?)";
        if ($stmt_insert = $conn->prepare($sql_insert)) {
            $stmt_insert->bind_param("ss", $target_audience, $info_details);
            if ($stmt_insert->execute()) {
                $status_message = [
                    'type' => 'success',
                    'text' => '✅ Information submitted successfully!'
                ];
            } else {
                $status_message = [
                    'type' => 'error',
                    'text' => 'Error saving information: ' . $stmt_insert->error
                ];
            }
            $stmt_insert->close();
        } else {
            $status_message = [
                'type' => 'error',
                'text' => 'Database error preparing statement: ' . $conn->error
            ];
        }
    }
}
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
                    <h3 class="text-2xl font-bold text-blue-700 mb-6">Create A General Message</h3>
                    
                    <?php if ($status_message): 
                        $alert_class = $status_message['type'] === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
                    ?>
                        <div class="p-4 mb-6 border-l-4 <?php echo $alert_class; ?> rounded-lg" role="alert">
                            <p class="font-bold"><?php echo strtoupper($status_message['type']); ?></p>
                            <p><?php echo $status_message['text']; ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="space-y-6">
                        
                    <div>
                        <label for="target_audeince" class="block text-sm font-medium text-gray-700 mb-1">Target Audience</label>
                        <select name="target_audience" id="target_audience" class="mt-1 block w-full shadow-lg sm:text-sm bg-blue-100 border-blue-700 rounded-md p-3 focus:ring-blue-600 border-blue-600 outline-blue-300">
                            <option value="Everyone">Everyone</option>
                            <option value="Doctors">Doctors</option>
                            <option value="Nurses">Nurses</option>
                            <option value="Patients">Patients</option>
                        </select>
                    </div>
                        <div>
                            <label for="info_details" class="block text-sm font-medium text-gray-700 mb-1">Info Details <span class="text-red-500">*</span></label>
                            <textarea id="info_details" name="info_details" rows="15" required class="mt-1 block w-full shadow-lg sm:text-sm border-blue-700 rounded-md p-3 focus:ring-blue-600 bg-blue-100 outline-blue-300" placeholder="Write Your Information Here..."></textarea>
                        </div>
</div>
                        <div class="pt-4 flex justify-end">
                            <button type="submit" name="submit_report" class="bg-blue-600 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-blue-700 transition duration-300 shadow-lg">
                                Submit Message 💾
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>