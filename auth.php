<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login / Signup</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body
    class="flex items-center justify-center min-h-screen bg-cover bg-center bg-no-repeat"
    style="background-image: url('http://192.168.5.3:11420/labsystem/asyv+aerial+2.jpg');"
  >
    <div class="bg-white/40 backdrop-blur-md p-8 rounded-lg shadow-md w-full max-w-md">
      <!-- Toggle Buttons -->
      <div class="flex justify-center mb-6">
        <button
          id="loginBtn"
          class="px-4 py-2 font-medium text-white bg-purple-600 rounded-l-md"
        >
          Login
        </button>
        <button
          id="signupBtn"
          class="px-4 py-2 font-medium text-purple-600 bg-purple-100 rounded-r-md"
        >
          Signup
        </button>
      </div>

      <!-- Login Form -->
      <form id="loginForm" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input
            type="email"
            class="w-full px-4 py-2 border rounded-md"
            required
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Password.</label>
          <input
            type="password"
            class="w-full px-4 py-2 border rounded-md"
            required
          />
        </div>
        <button
          class="w-full bg-purple-600 text-white py-2 rounded-md hover:bg-purple-700"
        >
          Login
        </button>
      </form>

      <!-- Signup Form -->
      <form id="signupForm" class="space-y-4 hidden">
        <div>
          <label class="block text-sm font-medium text-gray-700">Full Name</label>
          <input
            type="text"
            class="w-full px-4 py-2 border rounded-md"
            required
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input
            type="email"
            class="w-full px-4 py-2 border rounded-md"
            required
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Password</label>
          <input
            type="password"
            class="w-full px-4 py-2 border rounded-md"
            required
          />
        </div>
        <button
          class="w-full bg-purple-600 text-white py-2 rounded-md hover:bg-purple-700"
        >
          Sign Up
        </button>
      </form>

      <!-- Back to Home Button -->
      <div class="mt-6 text-center">
        <a
          href="index.php"
          class="inline-block bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition-colors duration-200"
        >
          Back to Home
        </a>
      </div>
    </div>

    <!-- Toggle Script -->
    <script>
      const loginBtn = document.getElementById("loginBtn");
      const signupBtn = document.getElementById("signupBtn");
      const loginForm = document.getElementById("loginForm");
      const signupForm = document.getElementById("signupForm");

      loginBtn.addEventListener("click", () => {
        loginForm.classList.remove("hidden");
        signupForm.classList.add("hidden");
        loginBtn.classList.replace("bg-purple-100", "bg-purple-600");
        loginBtn.classList.replace("text-purple-600", "text-white");
        signupBtn.classList.replace("bg-purple-600", "bg-purple-100");
        signupBtn.classList.replace("text-white", "text-purple-600");
      });

      signupBtn.addEventListener("click", () => {
        signupForm.classList.remove("hidden");
        loginForm.classList.add("hidden");
        signupBtn.classList.replace("bg-purple-100", "bg-purple-600");
        signupBtn.classList.replace("text-purple-600", "text-white");
        loginBtn.classList.replace("bg-purple-600", "bg-purple-100");
        loginBtn.classList.replace("text-white", "text-purple-600");
      });
    </script>
  </body>
</html>
