<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script
      src="https://kit.fontawesome.com/a2d9d6c6e8.js"
      crossorigin="anonymous"
    ></script>
  </head>
  <body class="bg-gray-50">
    <!-- Top Navbar -->
    <nav class="bg-white shadow p-4 flex justify-between items-center">
      <h1 class="text-xl font-bold text-purple-700">User Dashboard</h1>

      <div class="flex items-center gap-4">
        <!-- Notifications -->
        <button class="relative text-gray-700 hover:text-purple-700">
          <i class="fas fa-bell text-xl"></i>
          <span
            class="absolute top-0 right-0 inline-flex items-center justify-center px-1 py-0.5 text-xs font-bold leading-none text-white bg-red-600 rounded-full"
            >3</span
          >
        </button>

        <!-- Profile Dropdown -->
        <div class="relative">
          <button
            id="profileBtn"
            class="flex items-center space-x-2 focus:outline-none"
          >
            <img
              src="https://via.placeholder.com/32"
              alt="User Avatar"
              class="w-8 h-8 rounded-full"
            />
            <span class="text-gray-700 font-medium">Hi, User</span>
            <i class="fas fa-chevron-down text-sm text-gray-600"></i>
          </button>

          <!-- Dropdown -->
          <div
            id="profileMenu"
            class="hidden absolute right-0 mt-2 w-48 bg-white border rounded shadow-lg z-50"
          >
            <a
              href="#"
              class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50"
              >View Profile</a
            >
            <a
              href="auth.html"
              class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50"
              >Logout</a
            >
          </div>
        </div>
      </div>
    </nav>

    <!-- Dashboard Container -->
    <div class="max-w-7xl mx-auto p-6">
      <!-- Section: Admin Posts -->
      <section class="mb-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-2">📢 Admin Posts</h2>
        <div class="bg-white p-4 rounded shadow">
          <p class="text-gray-600">
            🌍 New gender equality campaign launching next week. Get involved!
          </p>
        </div>
      </section>

      <!-- Section: Courses -->
      <section class="mb-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-2">
          🎓 Your Courses
        </h2>
        <div class="grid md:grid-cols-2 gap-4">
          <div class="bg-white p-4 rounded shadow">
            <h3 class="font-bold text-purple-700">Gender Equality Basics</h3>
            <p class="text-gray-600 mb-2">Status: In Progress</p>
            <button
              class="bg-purple-600 text-white px-4 py-1 rounded hover:bg-purple-700"
            >
              Continue Course
            </button>
          </div>
          <div class="bg-white p-4 rounded shadow">
            <h3 class="font-bold text-purple-700">
              Women’s Rights in Rural Areas
            </h3>
            <p class="text-gray-600 mb-2">Status: Not Started</p>
            <button
              class="bg-purple-600 text-white px-4 py-1 rounded hover:bg-purple-700"
            >
              Start Course
            </button>
          </div>
        </div>
      </section>

      <!-- Section: Events -->
      <section class="mb-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-2">
          📅 Upcoming Events
        </h2>
        <ul class="bg-white p-4 rounded shadow space-y-2">
          <li>🌱 Gender Justice Workshop – Aug 12</li>
          <li>🌐 Online Panel on Rural Women's Empowerment – Aug 15</li>
        </ul>
      </section>

      <!-- Section: Certificates -->
      <section>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">
          🏅 Your Certificates
        </h2>
        <div class="bg-white p-4 rounded shadow">
          <p class="text-gray-600">You haven't completed any courses yet.</p>
          <!-- Example if completed -->
          <!--
        <div class="mt-2">
          <p class="text-green-600 font-semibold">✔️ Gender Equality Basics - Completed</p>
          <a href="certificate.pdf" download class="text-purple-600 underline">Download Certificate</a>
        </div>
        --></div>
      </section>
    </div>

    <!-- Toggle Profile Menu Script -->
    <script>
      const profileBtn = document.getElementById("profileBtn");
      const profileMenu = document.getElementById("profileMenu");

      profileBtn.addEventListener("click", () => {
        profileMenu.classList.toggle("hidden");
      });

      // Optional: close the dropdown when clicking outside
      document.addEventListener("click", (e) => {
        if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
          profileMenu.classList.add("hidden");
        }
      });
    </script>
  </body>
</html>
