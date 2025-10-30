<?php 
// ...existing code...
include ('config.php'); 
$name = $email = $password = $role =" ";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = 'Doctor'; // Default role
    $password = $_POST['password'] ?? '';
    $department = trim($_POST['department'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phoneNumber = trim($_POST['phoneNumber'] ?? '');

    if ($name === '' || $email === '' || $password === '' || $department === '' || $address === '' || $phoneNumber === '') {
        echo "<script>alert('Please fill all required fields');</script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email address');</script>";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO `users` (name, email, password, role, department, address, phoneNumber) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssssss", $name, $email, $hashed, $role, $department, $address, $phoneNumber);
            if ($stmt->execute()) {
                echo "<script>alert('New record created successfully');</script>";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Prepare failed: " . $conn->error;
        }
    }
}
// ...existing code...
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

<!-- 2. REGISTRATION / LOGIN PAGE -->
        <section id="auth-page" class="w-full bg-white p-8 rounded-xl shadow-2xl border border-gray-100">
            <div class="bg-white p-8 rounded-xl shadow-2xl border border-gray-100">
                <h2 id="auth-title" class="text-3xl font-bold text-center text-blue-700 mb-6">Add a Doctor</h2>

                <!-- Form -->
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input type="email" id="email" name="email" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-6">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" id="password" name= "password" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-6">
                        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                        <input type="text" id="address" name= "address" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div class="mb-6">
                        <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
                        <input type="text" id="department" name= "department" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-6">
                        <label for="phoneNumber" class="block text-sm font-medium text-gray-700">Phone Number</label>
                        <input type="text" id="phoneNumber" name= "phoneNumber" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div id="register-fields">
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" id="name" name="name" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                       <!-- <div class="mb-6">
                            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                            <select id="role" name="role" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="admin">Admin</option>
                                <option value="doctor">Doctor</option>
                                <option value="patient">Patient</option>
                            </select>
                        </div>-->
                    </div>

                    <button type="submit" id="auth-submit-btn" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition duration-300 transform hover:scale-[1.01] shadow-md">
                        Submit
                    </button>
                </form>

               <!-- <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        <span id="auth-link-text">Already have an account?</span>
                        <a href="login.php" class="text-blue-600 hover:text-blue-800 font-medium ml-1"> Login here </a>
                    </p>
                </div>-->
            </div>
        </section>
        </body>
</html>
<?php
$conn->close();
?>