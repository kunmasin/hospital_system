<?php
session_start();
include('config.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../hospital system/login.php");
    exit;
}

// Check role access
if (strtolower($_SESSION['role']) !== 'nurse') {
    echo "<script>alert('Access denied. Only nurse can access this function.'); window.location.href='login.php';</script>";
    exit;
}

// --- INITIAL DATA FETCH (Doctor Info & Patients List) ---
$users_list = [];
$status_message = null;

// Get doctor name from users table
if (isset($conn) && !$conn->connect_error) {
    // Fetch list of patients assigned to doctor
    $sql_users = "SELECT id, name, age, gender, department FROM users WHERE role ='patient' ";
    if ($stmt_patients = $conn->prepare($sql_users)) {
        $stmt_patients->execute();
        $result_patients = $stmt_patients->get_result();
        while ($row = $result_patients->fetch_assoc()) {
            $users_list[] = $row;
        }
        $stmt_patients->close();
    }
}

// --- FORM SUBMISSION LOGIC ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_report'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $department = filter_input(INPUT_POST, 'department', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $report_details = filter_input(INPUT_POST, 'report_details', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $report_date = date('Y-m-d H:i:s');

    // Get patient details
    $name = '';
    $age = '';
    if ($id) {
        $sql_users = "SELECT name, age FROM patients WHERE id = ?";
        if ($stmt_patient = $conn->prepare($sql_users)) {
            $stmt_patient->bind_param("i", $id);
            $stmt_patient->execute();
            $stmt_patient->bind_result($name, $age);
            $stmt_patient->fetch();
            $stmt_patient->close();
        }
    }

    if (empty($id) || empty($report_details) || empty($department)) {
        $status_message = [
            'type' => 'error',
            'text' => 'Please fill in all required fields.'
        ];
    } else {
        $sql_insert = "INSERT INTO reports (id, doctor_id, doctor, name, age, report_date, department, report_details) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt_insert = $conn->prepare($sql_insert)) {
            $stmt_insert->bind_param("iissssss", $id, $doctor_id, $doctor, $name, $age, $report_date, $department, $report_details);
            if ($stmt_insert->execute()) {
                $status_message = [
                    'type' => 'success',
                    'text' => '✅ Medical report submitted successfully!'
                ];
            } else {
                $status_message = [
                    'type' => 'error',
                    'text' => 'Error saving report: ' . $stmt_insert->error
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
                <div class="text-xl font-bold mb-8">Nurse Tools</div>
                <nav class="space-y-3">
                    <a href="dashboard.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📊 Overview</a>
                    <a href="doctors_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👨‍⚕️ Doctors</a>
                    <a href="patient_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👤 Patients</a>
                    <a href="all_appointments.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🗓️ Appointments</a>
                    <a href="make_reports.php" class="block px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 transition duration-200">📄 Make Reports</a>
                    <a href="all_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📄 View Reports</a>
                    <a href="view_info.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🔍 General Info</a>
                </nav>
            </aside>

            <div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto">
                <div class="">
                    <h3 class="text-2xl font-bold text-blue-700 mb-6">Create New Medical Report</h3>
                    
                    <?php if ($status_message): 
                        $alert_class = $status_message['type'] === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
                    ?>
                        <div class="p-4 mb-6 border-l-4 <?php echo $alert_class; ?> rounded-lg" role="alert">
                            <p class="font-bold"><?php echo strtoupper($status_message['type']); ?></p>
                            <p><?php echo $status_message['text']; ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="space-y-6">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="id" class="block text-sm font-medium text-gray-700 mb-1">Select Patient <span class="text-red-500">*</span></label>
                                <select id="id" name="id" required class="mt-1 block w-full pl-3 pr-10 py-2 shadow-lg bg-blue-100 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm bg-white">
                                    <?php if (count($users_list) > 0): ?>
                                        <option value="">-- Select Patient --</option>
                                        <?php foreach ($users_list as $patient): ?>
                                            <option value="<?php echo htmlspecialchars($patient['id']); ?>">
                                                <?php echo htmlspecialchars($patient['name']); ?> (Age: <?php echo htmlspecialchars($patient['age']); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>No patients assigned to you.</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="block text-sm font-medium text-gray-700 mb-1">Department & Ward <span class="text-red-500">*</span></label>
                            <div>
                                <label for="department" class="block text-sm font-medium text-gray-700 mb-1"> <!--<span class="text-red-500">*</span>--></label>
                                <select id="department" name="department" required class="mt-1 block w-full bg-blue-100 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm bg-white">
                                    <?php if (count($users_list) > 0): ?>
                                        <option value="">-- Select Department Ward --</option>
                                        <?php foreach ($users_list as $patient): ?>
                                            <option value="<?php echo htmlspecialchars($patient['id']); ?>">
                                                <?php echo htmlspecialchars($patient['department']); ?> 
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>No Department assigned to you.</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <!--<div>
                                <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Department & Ward <span class="text-red-500">*</span></label>
                                <input type="text" id="department" name="department" required placeholder="e.g., Cardiology / Ward 5" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md p-2.5">
                            </div>-->
                        </div>

                        <div>
                            <label for="report_details" class="block text-sm font-medium text-gray-700 mb-1">Report Details (Subjective, Objective, Assessment, Plan - SOAP Format Recommended) <span class="text-red-500">*</span></label>
                            <textarea id="report_details" name="report_details" rows="15" required class="mt-1 block w-full shadow-sm sm:text-sm bg-blue-100 border-blue-700 rounded-md p-3 focus:ring-blue-600 focus:border-blue-700" placeholder="e.g., 
History of Present Illness (S): Patient reports mild discomfort...
Physical Examination (O): Temperature: 36.9°C, Wound site: Clean...
Assessment / Diagnosis (A): Normal post-operative recovery...
Plan / Recommendation (P): Continue antibiotics..."></textarea>
                        </div>
</div>
                        <div class="pt-4 flex justify-end">
                            <button type="submit" name="submit_report" class="bg-blue-600 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-blue-700 transition duration-300 shadow-lg">
                                Submit Medical Report 💾
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>