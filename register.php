<?php 
// ...existing code...
include ('config.php'); 
$name = $email = $password = $role =" ";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $role = 'patient'; // Default role
    $password = $_POST['password'] ?? '';
    $department = trim($_POST['department'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phoneNumber = trim($_POST['phoneNumber'] ?? '');

    if ($name === '' || $email === '' || $age === '' || $gender === '' || $password === '' || $department === '' || $address === '' || $phoneNumber === '') {
        echo "<script>alert('Please fill all required fields');</script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email address');</script>";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO `users` (name, email,  password, role, age, gender, department, address, phoneNumber) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssssssss", $name, $email, $hashed, $role, $age, $gender, $department, $address, $phoneNumber);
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>HealthSync Hospital Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
    .hero-bg {
      background: linear-gradient(to right, rgba(37,99,235,0.85), rgba(56,189,248,0.85)),
        url('https://images.unsplash.com/photo-1588776814546-ec7e937b27ab?auto=format&fit=crop&w=1740&q=80');
      background-size: cover;
      background-position: center;
    }
    .feature-icon { font-size: 2.5rem; }
  </style>
</head>

<body class="bg-gray-50 text-gray-800">

  <!-- Header -->
  <header class="bg-white shadow-md sticky top-0 z-10">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <h1 class="flex items-center space-x-2 cursor-pointer">
        <img src="logo.png" alt="Logo" class="h-10 w-auto">
        <span class="text-2xl font-bold text-blue-700">HealthSync</span>
      </h1>
      <div class="flex items-center space-x-4">
        <a href="index.php" class="text-blue-600 hover:text-blue-800 font-medium hidden md:block">Home</a>
        <a href="index.php" class="text-gray-600 hover:text-blue-700 hidden md:block">Features</a>
        <a href="index.php" class="text-gray-600 hover:text-blue-700 hidden md:block">About</a>
        <a href="login.php" class="text-blue-800 px-4 py-2 rounded-lg  transition duration-300">
          Login 
        </a>
        <a href="register.php" class="text-blue-800 px-4 py-2 rounded-lg  transition duration-300 ">
          Register
        </a>
      </div>
    </nav>
  </header>
<!-- 2. REGISTRATION / LOGIN PAGE -->
        <section id="auth-page" class="w-full bg-white p-8 rounded-xl shadow-2xl border border-gray-100">
            <div class="bg-white p-8 rounded-xl shadow-2xl border border-gray-100">
                <h2 id="auth-title" class="text-3xl font-bold text-center text-blue-700 mb-6">Register as Patient</h2>

                <!-- Form -->
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input type="email" id="email" name="email" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="mb-4">
                        <label for="age" class="block text-sm font-medium text-gray-700">Age</label>
                        <input type="text" id="age" name="age" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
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
                        <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                        <input type="text" id="gender" name= "gender" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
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
                                <option value="admin">patient</option>
                                <option value="doctor">Doctor</option>
                                <option value="patient">Patient</option>
                            </select>
                        </div>-->
                    </div>

                    <button type="submit" id="auth-submit-btn" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition duration-300 transform hover:scale-[1.01] shadow-md">
                        Submit
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        <span id="auth-link-text">Already have an account?</span>
                        <a href="../login.php" class="text-blue-600 hover:text-blue-800 font-medium ml-1"> Login here </a>
                    </p>
                </div>
            </div>
        </section>
        <!-- Call to Action -->
  <section id="contact" class="py-16 bg-blue-700 text-center text-white">
    <h2 class="text-3xl font-bold">Ready to Transform Your Healthcare?</h2>
    <p class="mt-4 text-blue-100 max-w-2xl mx-auto">
      Join healthcare facilities already managing their operations with HealthSync.
    </p>
    <a href="register.php" class="mt-6 inline-block bg-white text-blue-700 px-8 py-3 rounded-xl font-semibold hover:bg-gray-100 shadow-lg transition transform hover:scale-105">
      Get Started Today
    </a>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-gray-400 py-8 text-center">
    <p>&copy; <?php echo date("Y"); ?> HealthSync Hospital Management — All Rights Reserved.</p>
  </footer>
</body>
</html>

<?php
$conn->close();
?>