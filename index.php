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
        <a href="#home" class="text-blue-600 hover:text-blue-800 font-medium hidden md:block">Home</a>
        <a href="#features" class="text-gray-600 hover:text-blue-700 hidden md:block">Features</a>
        <a href="#about" class="text-gray-600 hover:text-blue-700 hidden md:block">About</a>
        <a href="login.php" class="text-blue-800 px-4 py-2 rounded-lg  transition duration-300">
          Login 
        </a>
        <a href="register.php" class="text-blue-800 px-4 py-2 rounded-lg  transition duration-300 ">
          Register
        </a>
      </div>
    </nav>
  </header>

  <!-- Hero Section -->
  <section id="home" class="hero-bg text-white py-28 md:py-36">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center md:text-left flex flex-col md:flex-row items-center gap-10">
      <div class="md:w-1/2">
        <h1 class="text-5xl md:text-6xl font-extrabold leading-tight">
          Empowering Smarter, Safer <span class="text-blue-200">Healthcare</span>.
        </h1>
        <p class="mt-4 text-lg text-blue-100 max-w-lg">
          HealthSync is your all-in-one hospital management solution — simplifying patient care, appointment booking, billing, and staff coordination.
        </p>
        <a href="#contact" class="mt-8 inline-block bg-white text-blue-700 font-bold px-8 py-3 rounded-xl hover:bg-gray-100 transition shadow-lg transform hover:scale-105">
          Get Started
        </a>
      </div>
      <div class="md:w-1/2 flex justify-center">
        <img src="https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=800&q=80"
             alt="Hospital professionals collaborating"
             class="rounded-2xl shadow-2xl w-full max-w-md border-4 border-white/20">
      </div>
    </div>
  </section>

  <!-- Features -->
  <section id="features" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Smart Hospital Features</h2>
      <p class="mt-3 text-gray-600 max-w-2xl mx-auto">
        Intuitive tools designed to enhance patient experience, reduce administrative stress, and improve workflow.
      </p>

      <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
        <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition border-t-4 border-blue-600">
          <div class="text-blue-600 feature-icon mb-4">🩺</div>
          <h3 class="text-xl font-semibold text-gray-900">Comprehensive Patient Records</h3>
          <p class="mt-2 text-gray-600">Secure, centralized access to all patient histories, diagnoses, and medications.</p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition border-t-4 border-green-600">
          <div class="text-green-600 feature-icon mb-4">📅</div>
          <h3 class="text-xl font-semibold text-gray-900">Appointment Scheduling</h3>
          <p class="mt-2 text-gray-600">Book and manage appointments easily with automated reminders and time tracking.</p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition border-t-4 border-indigo-600">
          <div class="text-indigo-600 feature-icon mb-4">📊</div>
          <h3 class="text-xl font-semibold text-gray-900">Analytics Dashboard</h3>
          <p class="mt-2 text-gray-600">Monitor performance, patient flow, and key hospital metrics in real-time.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-12 items-center">
      <div>
        <img src="care.jpg" alt="Hospital ward" class="rounded-2xl shadow-lg w-full">
      </div>
      <div>
        <h2 class="text-3xl font-bold text-gray-900">About HealthSync</h2>
        <p class="mt-4 text-gray-600 leading-relaxed">
          HealthSync is a next-generation hospital management system designed to bring efficiency and innovation into healthcare operations. From patient admissions to billing and reporting, every module is built to save time, minimize errors, and enhance patient satisfaction.
        </p>
        <ul class="mt-6 space-y-3 text-gray-700">
          <li>✔️ HIPAA-compliant and data-secure platform</li>
          <li>✔️ Accessible on all devices</li>
          <li>✔️ Built for hospitals, clinics, and diagnostic centers</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="bg-gray-100 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h2 class="text-3xl font-bold text-gray-900">What Our Clients Say</h2>
      <div class="mt-10 grid md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-xl shadow">
          <p class="text-gray-600 italic">“HealthSync has transformed how we manage our hospital operations. Patient satisfaction has improved drastically!”</p>
          <div class="mt-4 font-semibold text-blue-700">Aisha Ndana</div>
        </div>
        <div class="bg-white p-8 rounded-xl shadow">
          <p class="text-gray-600 italic">“Our staff now work seamlessly between departments. It's an absolute game changer.”</p>
          <div class="mt-4 font-semibold text-blue-700">Emeka Okoro</div>
        </div>
        <div class="bg-white p-8 rounded-xl shadow">
          <p class="text-gray-600 italic">“Billing, scheduling, and record management — all integrated. Couldn't ask for better.”</p>
          <div class="mt-4 font-semibold text-blue-700">Lillian Yusuf</div>
        </div>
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
