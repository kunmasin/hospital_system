<?php
session_start();
include('config.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../hospital system/login.php");
    exit;
}

// Check role access
if (strtolower($_SESSION['role']) !== 'doctor') {
    echo "<script>alert('Access denied. Only doctors can access this function.'); window.location.href='login.php';</script>";
    exit;
}

// --- INITIAL DATA FETCH (Doctor Info & Patients List) ---
$doctor_id = $_SESSION['user_id'];
$patients_list = [];
$status_message = null;

// Get doctor name from users table
if (isset($conn) && !$conn->connect_error) {
    $sql_doctor = "SELECT name FROM users WHERE id = ?";
    if ($stmt_doc = $conn->prepare($sql_doctor)) {
        $stmt_doc->bind_param("i", $doctor_id);
        $stmt_doc->execute();
        $stmt_doc->bind_result($doctor);
        $stmt_doc->fetch();
        $stmt_doc->close();
    }

    // Fetch list of users assigned to doctor
    $sql_patients = "SELECT id, name, age, gender, department FROM users WHERE assigned_doctor_id = ?";
    if ($stmt_patients = $conn->prepare($sql_patients)) {
        $stmt_patients->bind_param("i", $doctor_id);
        $stmt_patients->execute();
        $result_patients = $stmt_patients->get_result();
        while ($row = $result_patients->fetch_assoc()) {
            $patients_list[] = $row;
        }
        $stmt_patients->close();
    }
}

// --- FORM SUBMISSION LOGIC ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_schedule'])) {
    $patient_name = filter_input(INPUT_POST, 'patient_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $doctor_id = $_SESSION['user_id'];
    $appointment_date = filter_input(INPUT_POST, 'appointment_date', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $reason = filter_input(INPUT_POST, 'reason', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Get patient details
    $name = '';
    $age = '';
    if ($patient_name) {
        $sql_patient = "SELECT name FROM users WHERE name = ?";
        if ($stmt_patient = $conn->prepare($sql_patient)) {
            $stmt_patient->bind_param("s", $patient_name);
            $stmt_patient->execute();
            $stmt_patient->bind_result($patient_name);
            $stmt_patient->fetch();
            $stmt_patient->close();
        }
    }

    if (empty($patient_name) || empty($doctor_id) || empty($appointment_date) || empty($reason) || empty($title)) {
        $status_message = [
            'status' => 'error',
            'text' => 'Please fill in all required fields.'
        ];
    } else {
        $sql_insert = "INSERT INTO appointments (patient_name, doctor_id, appointment_date, reason, title) VALUES (?, ?, ?, ?, ?)";
        if ($stmt_insert = $conn->prepare($sql_insert)) {
            $stmt_insert->bind_param("sisss", $patient_name, $doctor_id, $appointment_date, $reason,  $title);
            if ($stmt_insert->execute()) {
                $status_message = [
                    'status' => 'success',
                    'text' => '✅ Appointment created successfully!'
                ];
            } else {
                $status_message = [
                    'status' => 'error',
                    'text' => 'Error saving appointment: ' . $stmt_insert->error
                ];
            }
            $stmt_insert->close();
        } else {
            $status_message = [
                'status' => 'error',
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
                <div class="text-xl font-bold mb-8">Doctor Tools</div>
                <nav class="space-y-3">
                    <a href="dashboard.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700  transition duration-200">📊 Overview</a>
                    <a href="doctors_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👨‍⚕️ Doctors</a>
                    <a href="patient_list.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">👤 Patients</a>
                    <a href="all_appointments.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🗓️ Appointments</a>
                    <a href="make_reports.php" class="block px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 transition duration-200">📄 Make Reports</a>
                    <a href="all_reports.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">📄 View Reports</a>
                    <a href="view_info.php" class="block px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">🔍 View Info</a>
                </nav>
            </aside>

            <div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto">
                <div class="">
                    <h3 class="text-2xl font-bold text-blue-700 mb-6">Create Appointment</h3>
                    
                    <?php if ($status_message): 
                        $alert_class = $status_message['status'] === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
                    ?>
                        <div class="p-4 mb-6 border-l-4 <?php echo $alert_class; ?> rounded-lg" role="alert">
                            <p class="font-bold"><?php echo strtoupper($status_message['text']); ?></p>
                            <p><?php echo $status_message['status']; ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="space-y-6">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="patient_name" class="block text-sm font-medium text-gray-700 mb-1">Select Patient <span class="text-red-500">*</span></label>
                                <select id="patient_name" name="patient_name" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm bg-white">
                                    <?php if (count($patients_list) > 0): ?>
                                        <option value="">-- Select Patient --</option>
                                        <?php foreach ($patients_list as $patient_name): ?>
                                            <option value="<?php echo htmlspecialchars($patient_name['name']); ?>">
                                                <?php echo htmlspecialchars($patient_name['name']); ?> 
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>No users patient available.</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div>
                                <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Doctor ID <span class="text-red-500">*</span></label>
                                <select id="doctor_id" name="doctor_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm bg-white">
                                    <option value="">-- Select Doctor ID --</option>
                                    <option value="<?php echo htmlspecialchars($doctor_id); ?>">
                                        <?php echo htmlspecialchars($doctor_id); ?>
                                    </option>

                                </select>
                            </div>

                            <div class="">
                                <label for="appointment_date">Pick a date and time for the appointment</label>  
                                <input type="datetime-local" id="appointment_date" name="appointment_date" required class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md p-2.5">
                            </div>

                           

                           <div class="block text-sm font-medium text-gray-700 mb-1"><!--Department & Ward <span class="text-red-500">*</span>--></label>
                          
                            
                            <div class="">
                                <label for="title">Title of Appointment</label>  
                                <input type="text" id="title" name="title" required class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md p-2.5">
                            </div>

                            
                            <!--<div>
                                <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Department & Ward <span class="text-red-500">*</span></label>
                                <input status="text" id="department" name="department" required placeholder="e.g., Cardiology / Ward 5" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md p-2.5">
                            </div>-->
                        </div>

                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Appointment Details (Subjective, Objective, Assessment, Plan - SOAP Format Recommended) <span class="text-red-500">*</span></label>
                            <textarea id="reason" name="reason" rows="15" required class="mt-1 block w-full shadow-sm sm:text-sm border-blue-700 rounded-md p-3 focus:ring-blue-600 focus:border-blue-700" placeholder="e.g., 
History of Present Illness (S): Patient reports mild discomfort...
Physical Examination (O): Temperature: 36.9°C, Wound site: Clean...
Assessment / Diagnosis (A): Normal post-operative recovery...
Plan / Recommendation (P): Continue antibiotics..."></textarea>
                        </div>
</div>
                        <div class="pt-4 flex justify-end">
                            <button status="submit" name="submit_schedule" class="bg-blue-600 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-blue-700 transition duration-300 shadow-lg">
                                Submit Schedule 💾
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>