<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script
      src="https://kit.fontawesome.com/a2d9d6c6e8.js"
      crossorigin="anonymous"
    ></script>
  </head>
  <body class="bg-gray-50">
    <!-- Top Nav -->
    <nav class="bg-white shadow p-4 flex justify-between items-center">
      <h1 class="text-xl font-bold text-purple-700">Admin Dashboard</h1>

      <div class="flex items-center gap-4">
        <button class="relative text-gray-700 hover:text-purple-700">
          <i class="fas fa-bell text-xl"></i>
          <span
            class="absolute top-0 right-0 px-1 py-0.5 text-xs text-white bg-red-600 rounded-full"
            >2</span
          >
        </button>
        <div class="relative">
          <button id="adminProfileBtn" class="flex items-center gap-2">
            <img
              src="https://via.placeholder.com/32"
              class="w-8 h-8 rounded-full"
              alt="Admin Avatar"
            />
            <span class="text-gray-700 font-medium">Admin</span>
            <i class="fas fa-chevron-down text-sm text-gray-600"></i>
          </button>
          <div
            id="adminMenu"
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

    <!-- Admin Panel -->
    <div class="max-w-7xl mx-auto p-6 space-y-8">
      <!-- Announcements -->
      <section>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">
          📢 Post Announcement
        </h2>
        <form class="bg-white p-4 rounded shadow space-y-4">
          <textarea
            class="w-full border rounded p-2"
            rows="3"
            placeholder="Type your announcement..."
          ></textarea>
          <button
            class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700"
          >
            Post
          </button>
        </form>

        <!-- Posted Announcements -->
        <div class="bg-white mt-4 p-4 rounded shadow space-y-4">
          <div class="flex justify-between items-start">
            <p class="text-gray-700">
              🌍 Gender equality campaign launching next week!
            </p>
            <div class="space-x-2 text-sm">
              <button class="text-blue-600 hover:underline">Edit</button>
              <button class="text-red-600 hover:underline">Delete</button>
            </div>
          </div>
        </div>
      </section>

      <!-- Courses -->
      <section>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">
          🎓 Manage Courses
        </h2>
        <div class="bg-white p-4 rounded shadow space-y-4">
          <form class="space-y-2">
            <input
              type="text"
              placeholder="Link of an icon to relate"
              class="w-full border p-2 rounded"
            />
            <input
              type="text"
              placeholder="Course Title"
              class="w-full border p-2 rounded"
            />
            <textarea
              placeholder="Course Description"
              class="w-full border p-2 rounded"
              rows="2"
            ></textarea>
            <textarea
              placeholder="Time to go"
              class="w-full border p-2 rounded"
              rows="2"
            ></textarea>
            <button
              class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700"
            >
              Add Course
            </button>
          </form>
          <hr />
          <ul class="space-y-2">
            <li class="flex justify-between items-center">
              <span>Gender Equality Basics</span>
              <div class="space-x-2 text-sm">
                <button class="text-blue-600 hover:underline">Edit</button>
                <button class="text-red-600 hover:underline">Delete</button>
              </div>
            </li>
            <li class="flex justify-between items-center">
              <span>Women's Rights in Rural Areas</span>
              <div class="space-x-2 text-sm">
                <button class="text-blue-600 hover:underline">Edit</button>
                <button class="text-red-600 hover:underline">Delete</button>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <!-- Events -->
      <section>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">
          📅 Manage Events
        </h2>
        <form class="bg-white p-4 rounded shadow space-y-2">
          <input
            type="text"
            placeholder="Status"
            class="w-full border p-2 rounded"
          />
          <input
            type="text"
            placeholder="Event Title"
            class="w-full border p-2 rounded"
          />
          <input type="date" class="w-full border p-2 rounded" />

          <input
            type="text"
            placeholder="Event Title"
            class="w-full border p-2 rounded"
          />
          <textarea
              placeholder="Description"
              class="w-full border p-2 rounded"
              rows="2"
            ></textarea>
             <input
            type="text"
            placeholder="Date & time"
            class="w-full border p-2 rounded"
          />

           <input
            type="text"
            placeholder="Venue"
            class="w-full border p-2 rounded"
          />


           <input
            type="text"
            placeholder="People concerned"
            class="w-full border p-2 rounded"
          />

           <input
            type="text"
            placeholder="Caution note"
            class="w-full border p-2 rounded"
          />
          <button
            class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700"
          >
          

            Add Event
          </button>
        </form>
        <div class="bg-white mt-4 p-4 rounded shadow space-y-4">
          <div class="flex justify-between items-center">
            <span>🌱 Gender Justice Workshop – Aug 12</span>
            <div class="space-x-2 text-sm">
              <button class="text-blue-600 hover:underline">Edit</button>
              <button class="text-red-600 hover:underline">Delete</button>
            </div>
          </div>
          <div class="flex justify-between items-center">
            <span>🌐 Rural Women's Empowerment Panel – Aug 15</span>
            <div class="space-x-2 text-sm">
              <button class="text-blue-600 hover:underline">Edit</button>
              <button class="text-red-600 hover:underline">Delete</button>
            </div>
          </div>
        </div>
      </section>

      <!-- User Progress -->
      <section>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">
          👥 User Progress
        </h2>
        <div class="bg-white p-4 rounded shadow space-y-2">
          <div class="flex justify-between">
            <span>Alice Johnson - Completed: 1/2 courses</span>
            <button class="text-sm text-green-600 hover:underline">
              Issue Certificate
            </button>
          </div>
          <div class="flex justify-between">
            <span>Mark Temba - Completed: 2/2 courses</span>
            <button class="text-sm text-green-600 hover:underline">
              Issue Certificate
            </button>
          </div>
        </div>
      </section>
    </div>

    <!-- Toggle Script -->
    <script>
      const profileBtn = document.getElementById("adminProfileBtn");
      const profileMenu = document.getElementById("adminMenu");

      profileBtn.addEventListener("click", () => {
        profileMenu.classList.toggle("hidden");
      });

      document.addEventListener("click", (e) => {
        if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
          profileMenu.classList.add("hidden");
        }
      });
    </script>
  </body>
</html>
