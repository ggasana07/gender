<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Equal Voices | High School Gender Equality Initiative</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <style>
      .gradient-bg {
        background: url('http://192.168.5.3:11420/labsystem/asyv+aerial+2.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
}
      .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      }
      .parallax {
        background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
      }
      .flip-card {
        perspective: 1000px;
      }
      .flip-card-inner {
        transition: transform 0.6s;
        transform-style: preserve-3d;
      }
      .flip-card:hover .flip-card-inner {
        transform: rotateY(180deg);
      }
      .flip-card-front,
      .flip-card-back {
        backface-visibility: hidden;
      }
      .flip-card-back {
        transform: rotateY(180deg);
      }
      .pulse-animation {
        animation: pulse 2s infinite;
      }
      @keyframes pulse {
        0% {
          transform: scale(1);
        }
        50% {
          transform: scale(1.05);
        }
        100% {
          transform: scale(1);
        }
      }
      .md:flex items-center {
        background-color: #ffa74eb0;
      }
      .fade-in {
        animation: fadeIn 1.5s ease-in;
      }
      @keyframes fadeIn {
        from {
          opacity: 0;
        }
        to {
          opacity: 1;
        }
      }
      .wave {
        animation-name: wave-animation;
        animation-duration: 2.5s;
        animation-iteration-count: infinite;
        transform-origin: 70% 70%;
        display: inline-block;
      }
      @keyframes wave-animation {
        0% {
          transform: rotate(0deg);
        }
        10% {
          transform: rotate(14deg);
        }
        20% {
          transform: rotate(-8deg);
        }
        30% {
          transform: rotate(14deg);
        }
        40% {
          transform: rotate(-4deg);
        }
        50% {
          transform: rotate(10deg);
        }
        60% {
          transform: rotate(0deg);
        }
        100% {
          transform: rotate(0deg);
        }
      }
      .glow {
        animation: glow 2s ease-in-out infinite alternate;
      }
      @keyframes glow {
        from {
          text-shadow: 0 0 5px #fff, 0 0 10px #fff, 0 0 15px #e60073,
            0 0 20px #e60073;
        }
        to {
          text-shadow: 0 0 10px #fff, 0 0 20px #ff4da6, 0 0 30px #ff4da6,
            0 0 40px #ff4da6;
        }
      }
      .floating {
        animation: floating 3s ease-in-out infinite;
      }
      @keyframes floating {
        0% {
          transform: translateY(0px);
        }
        50% {
          transform: translateY(-15px);
        }
        100% {
          transform: translateY(0px);
        }
      }
      .scroll-down {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        font-size: 2rem;
        animation: bounce 2s infinite;
      }
      @keyframes bounce {
        0%,
        20%,
        50%,
        80%,
        100% {
          transform: translateY(0);
        }
        40% {
          transform: translateY(-20px);
        }
        60% {
          transform: translateY(-10px);
        }
      }
      
    </style>
  </head>
  <body class="font-sans bg-gray-50">
    <!-- Navigation -->
    <nav
      class="bg-white shadow-lg sticky top-0 z-50 transition-all duration-300"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <div class="flex-shrink-0 flex items-center">
              <div class="logo-12" style="width: 60px">
                <img src="data:image/png;base64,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" alt="logo" />
              </div>
              <span class="text-xl font-bold text-gray-900"
                >Equal Voices in the village</span
              >
              <i class="fas fa-venus-mars text-purple-600 text-2xl mr-2"></i>
            </div>
          </div>
<div class="hidden md:ml-6 md:flex md:items-center md:space-x-8">
  <a
    href="#home"
    class="text-gray-900 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors duration-300"
  >Home</a>
  <a
    href="#about"
    class="text-gray-900 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors duration-300"
  >About</a>
  <a
    href="#courses"
    class="text-gray-900 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors duration-300"
  >Courses</a>
  <a
    href="#events"
    class="text-gray-900 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors duration-300"
  >Events</a>
  <a
    href="#stories"
    class="text-gray-900 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors duration-300"
  >Stories</a>

  <!-- Added Get Involved button -->
  <a
  href="auth.php"
  class="bg-purple-600 text-white px-4 py-2 text-sm font-medium rounded-md hover:bg-purple-700 transition-colors duration-300"
>
  Get Involved
</a>

</div>

          <div class="-mr-2 flex items-center md:hidden">
            <button
              type="button"
              id="mobile-menu-button"
              class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition-colors duration-300"
            >
              <span class="sr-only">Open main menu</span>
              <i class="fas fa-bars"></i>
            </button>
          </div>
        </div>
      </div>
      <!-- Mobile menu -->
      <div class="hidden md:hidden" id="mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
          <a
            href="#home"
            class="bg-purple-50 text-purple-600 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300"
            >Home</a
          >
          <a
            href="#about"
            class="text-gray-900 hover:bg-gray-50 hover:text-purple-600 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300"
            >About</a
          >
          <a
            href="#courses"
            class="text-gray-900 hover:bg-gray-50 hover:text-purple-600 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300"
            >Courses</a
          >
          <a
            href="#events"
            class="text-gray-900 hover:bg-gray-50 hover:text-purple-600 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300"
            >Events</a
          >
          <a
            href="#stories"
            class="text-gray-900 hover:bg-gray-50 hover:text-purple-600 block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300"
            >Stories</a
          >
          <a
            href="auth.php"
            class="bg-purple-600 text-white block px-3 py-2 rounded-md text-base font-medium transition-colors duration-300"
            >Get Involved</a
          >
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="gradient-bg text-white relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
        <div class="md:flex items-center">
          <div class="md:w-1/2 mb-10 md:mb-0 fade-in">
            <h1 id="animated-text" class="text-4xl md:text-5xl font-bold mb-6 style="color: green"">
              Building Gender Equality in
              <span id="special-part" class="glow" style="color: #ff7a3359"
                >ASYV</span
              >
            </h1>
            <p class="text-xl mb-8">
              Join us in creating a more inclusive environment where every
              student has equal opportunities to thrive and succeed.
            </p>
            <!-- <div
              class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4"
            >
              <a
                href="#course"
                class="bg-white text-purple-600 px-6 py-3 rounded-md text-lg font-semibold text-center hover:bg-gray-100 transition duration-300 transform hover:scale-105"
                >Explore Courses</a
              >
              <a
                href="#event"
                class="bg-transparent border-2 border-white px-6 py-3 rounded-md text-lg font-semibold text-center hover:bg-white hover:text-purple-600 transition duration-300 transform hover:scale-105"
                >Upcoming Events</a
              >
            </div> -->
          </div>
          <!-- <div class="md:w-1/2 flex justify-center">
            <img
              src="Untitled design.png"
              alt="Diverse group of students"
              class="rounded-lg shadow-2xl max-w-md w-full floating"
            />
          </div> -->
        </div>
      </div>
      <div class="scroll-down">
        <a href="#about" class="text-white"
          ><i class="fas fa-chevron-down"></i
        ></a>
      </div>
      <div class="absolute bottom-0 left-0 right-0 overflow-hidden">
        <svg
          viewBox="0 0 1440 320"
          xmlns="http://www.w3.org/2000/svg"
          preserveAspectRatio="none"
        >
          <path
            fill="#ffffff"
            fill-opacity="1"
            d="M0,256L48,261.3C96,267,192,277,288,250.7C384,224,480,160,576,160C672,160,768,224,864,218.7C960,213,1056,139,1152,117.3C1248,96,1344,128,1392,144L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"
          ></path>
        </svg>
      </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-white py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
          <div
            class="bg-purple-50 p-6 rounded-lg transform transition duration-500 hover:scale-105"
          >
            <div
              class="text-purple-600 text-4xl font-bold mb-2"
              id="students-count"
            >
              0
            </div>
            <div class="text-gray-700 font-medium">Students Engaged</div>
            <div class="mt-4">
              <i class="fas fa-users text-purple-400 text-2xl"></i>
            </div>
          </div>
          <div
            class="bg-pink-50 p-6 rounded-lg transform transition duration-500 hover:scale-105"
          >
            <div
              class="text-pink-600 text-4xl font-bold mb-2"
              id="events-count"
            >
              0
            </div>
            <div class="text-gray-700 font-medium">Events Hosted</div>
            <div class="mt-4">
              <i class="fas fa-calendar-check text-pink-400 text-2xl"></i>
            </div>
          </div>
          <div
            class="bg-indigo-50 p-6 rounded-lg transform transition duration-500 hover:scale-105"
          >
            <div
              class="text-indigo-600 text-4xl font-bold mb-2"
              id="courses-count"
            >
              0
            </div>
            <div class="text-gray-700 font-medium">Courses Offered</div>
            <div class="mt-4">
              <i class="fas fa-book-open text-indigo-400 text-2xl"></i>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">
            Why Gender Equality Matters <span class="wave">👋</span>HI
          </h2>
          <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            We believe that every student, regardless of gender, deserves equal
            opportunities to learn, grow, and succeed in our school community.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
          <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h3>
            <p class="text-gray-600 mb-6">
              To create a school environment where all students feel valued,
              respected, and empowered regardless of gender identity. We aim to
              break down stereotypes, challenge biases, and foster understanding
              through education and dialogue.
            </p>

            <h3 class="text-2xl font-bold text-gray-900 mb-4">What We Do</h3>
            <ul class="space-y-4">
              <li class="flex items-start">
                <i class="fas fa-check-circle text-purple-500 mt-1 mr-3"></i>
                <span class="text-gray-700"
                  >Provide educational workshops and courses on gender
                  equality</span
                >
              </li>
              <li class="flex items-start">
                <i class="fas fa-check-circle text-purple-500 mt-1 mr-3"></i>
                <span class="text-gray-700"
                  >Organize awareness campaigns and events throughout the
                  year</span
                >
              </li>
              <li class="flex items-start">
                <i class="fas fa-check-circle text-purple-500 mt-1 mr-3"></i>
                <span class="text-gray-700"
                  >Offer mentorship programs pairing students with role
                  models</span
                >
              </li>
              <li class="flex items-start">
                <i class="fas fa-check-circle text-purple-500 mt-1 mr-3"></i>
                <span class="text-gray-700"
                  >Create safe spaces for discussions about gender-related
                  issues</span
                >
              </li>
            </ul>
          </div>
          <div class="relative">
            <div
              class="bg-purple-100 rounded-lg p-6 shadow-lg transform transition duration-500 hover:scale-[1.02]"
            >
              <h3 class="text-xl font-bold text-gray-900 mb-4">
                Did You Know?
              </h3>
              <div class="space-y-4">
                <div
                  class="bg-white p-4 rounded-lg shadow transform transition duration-300 hover:bg-purple-50"
                >
                  <p class="text-gray-700">
                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                    Students in gender-equal environments perform better
                    academically and report higher levels of well-being.
                  </p>
                </div>
                <div
                  class="bg-white p-4 rounded-lg shadow transform transition duration-300 hover:bg-purple-50"
                >
                  <p class="text-gray-700">
                    <i class="fas fa-heart text-red-500 mr-2"></i> Challenging
                    gender stereotypes helps reduce bullying and creates a more
                    inclusive school culture.
                  </p>
                </div>
                <div
                  class="bg-white p-4 rounded-lg shadow transform transition duration-300 hover:bg-purple-50"
                >
                  <p class="text-gray-700">
                    <i class="fas fa-trophy text-blue-500 mr-2"></i> Schools
                    that promote gender equality see improved leadership
                    opportunities for all students.
                  </p>
                </div>
              </div>
            </div>
            <div
              class="absolute -bottom-6 -right-6 bg-pink-100 rounded-lg p-6 shadow-lg w-3/4 z-10 transform transition duration-500 hover:scale-105"
            >
              <div class="flex items-center">
                <div class="bg-purple-600 text-white p-3 rounded-full mr-4">
                  <i class="fas fa-question-circle text-xl"></i>
                </div>
                <div>
                  <h4 class="font-bold text-gray-900">Have Questions?</h4>
                  <p class="text-gray-700 text-sm">
                    Our student ambassadors are here to help!
                  </p>
                  <a href="#footer">
  <button 
    class="mt-2 text-purple-600 text-sm font-medium hover:text-purple-800 transition-colors duration-300"
  >
    Contact Us <i class="fas fa-arrow-right ml-1"></i>
  </button>
</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Courses Section -->
    <section id="courses" class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">
            Educational Courses
          </h2>
          <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Explore our interactive courses designed to educate and empower
            students about gender equality.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Course 1 -->
          <div
            class="course-card bg-white rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl"
          >
            <div
              class="h-48 bg-purple-100 flex items-center justify-center relative"
            >
              <i class="fas fa-brain text-purple-600 text-6xl"></i>
              <div
                class="absolute top-4 right-4 bg-purple-600 text-white text-xs font-semibold px-2 py-1 rounded-full"
              >
                NEW
              </div>
            </div>
            <div class="p-6">
              <div class="flex justify-between items-start mb-2">
                <h3 class="text-xl font-bold text-gray-900">
                  Understanding Gender
                </h3>
                <span
                  class="bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded"
                  >Beginner</span
                >
              </div>
              <p class="text-gray-600 mb-4">
                Learn about gender identity, expression, and the spectrum of
                gender diversity.
              </p>
              <div class="flex justify-between items-center">
                <div class="flex items-center text-sm text-gray-500">
                  <i class="far fa-clock mr-1"></i>
                  <span>4 weeks</span>
                </div>
                <a href="auth.php">
                  <button
                  class="text-purple-600 font-medium hover:text-purple-800 transition-colors duration-300 flex items-center"
                >
                  Enroll Now <i class="fas fa-arrow-right ml-2"></i>
                </button>
                </a>
              </div>
            </div>
          </div>

          <!-- Course 2 -->
          <div
            class="course-card bg-white rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl"
          >
            <div class="h-48 bg-pink-100 flex items-center justify-center">
              <i class="fas fa-balance-scale-right text-pink-600 text-6xl"></i>
            </div>
            <div class="p-6">
              <div class="flex justify-between items-start mb-2">
                <h3 class="text-xl font-bold text-gray-900">
                  Gender & Leadership
                </h3>
                <span
                  class="bg-pink-100 text-pink-800 text-xs font-semibold px-2.5 py-0.5 rounded"
                  >Intermediate</span
                >
              </div>
              <p class="text-gray-600 mb-4">
                Explore how gender influences leadership opportunities and
                develop your leadership potential.
              </p>
              <div class="flex justify-between items-center">
                <div class="flex items-center text-sm text-gray-500">
                  <i class="far fa-clock mr-1"></i>
                  <span>6 weeks</span>
                </div>
                <a href="auth.php">
                  <button
                  class="text-purple-600 font-medium hover:text-purple-800 transition-colors duration-300 flex items-center"
                >
                  Enroll Now <i class="fas fa-arrow-right ml-2"></i>
                </button>
                </a>
              </div>
            </div>
          </div>

          <!-- Course 3 -->
          <div
            class="course-card bg-white rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl"
          >
            <div class="h-48 bg-indigo-100 flex items-center justify-center">
              <i class="fas fa-hands-helping text-indigo-600 text-6xl"></i>
            </div>
            <div class="p-6">
              <div class="flex justify-between items-start mb-2">
                <h3 class="text-xl font-bold text-gray-900">
                  Allyship in Action
                </h3>
                <span
                  class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded"
                  >Advanced</span
                >
              </div>
              <p class="text-gray-600 mb-4">
                Learn practical strategies to support gender equality and become
                an effective ally.
              </p>
              <div class="flex justify-between items-center">
                <div class="flex items-center text-sm text-gray-500">
                  <i class="far fa-clock mr-1"></i>
                  <span>8 weeks</span>
                </div>
                <a href="auth.php">
                  <button
                  class="text-indigo-600 font-medium hover:text-indigo-800 transition-colors duration-300 flex items-center"
                >
                  Enroll Now <i class="fas fa-arrow-right ml-2"></i>
                </button>
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-12">
          <a
            href="auth.php"
            class="inline-flex items-center text-purple-600 font-semibold hover:text-purple-800 transition-colors duration-300"
          >
            View All Courses
            <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>
      </div>
    </section>

    <!-- Interactive Quiz Section -->
    <section class="py-16 bg-purple-50">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
          class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-500 hover:shadow-xl"
        >
          <div class="md:flex">
            <div class="md:w-1/2 bg-purple-600 p-8 text-white">
              <h2 class="text-2xl font-bold mb-4">Test Your Knowledge</h2>
              <p class="mb-6">
                Take our quick quiz to see how much you know about gender
                equality issues.
              </p>
              <div class="flex items-center">
                <i class="fas fa-star text-yellow-300 text-2xl mr-2"></i>
                <span>Top scorers get featured on our leaderboard!</span>
              </div>
              <div class="mt-6">
                <img
                  src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80"
                  alt="Students taking quiz"
                  class="rounded-lg shadow"
                />
              </div>
            </div>
            <div class="md:w-1/2 p-8">
              <div id="quiz-container">
                <h3 class="text-xl font-semibold mb-6">Gender Equality Quiz</h3>
                <div
                  id="quiz-progress"
                  class="h-1 bg-gray-200 rounded-full mb-6"
                >
                  <div
                    class="h-full bg-purple-600 rounded-full"
                    style="width: 0%"
                  ></div>
                </div>
                <div id="quiz-question" class="mb-6">
                  <p class="font-medium mb-4">
                    What percentage of countries have reached gender parity in
                    education?
                  </p>
                  <div class="space-y-3">
                    <button
                      class="quiz-option w-full text-left px-4 py-2 border border-gray-300 rounded-lg hover:bg-purple-50 transition-colors duration-300"
                    >
                      A) 25%
                    </button>
                    <button
                      class="quiz-option w-full text-left px-4 py-2 border border-gray-300 rounded-lg hover:bg-purple-50 transition-colors duration-300"
                    >
                      B) 50%
                    </button>
                    <button
                      class="quiz-option w-full text-left px-4 py-2 border border-gray-300 rounded-lg hover:bg-purple-50 transition-colors duration-300"
                    >
                      C) 75%
                    </button>
                    <button
                      class="quiz-option w-full text-left px-4 py-2 border border-gray-300 rounded-lg hover:bg-purple-50 transition-colors duration-300"
                    >
                      D) Less than 10%
                    </button>
                  </div>
                </div>
                <button
                  id="quiz-next"
                  class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors duration-300 disabled:opacity-50"
                  disabled
                >
                  Next Question
                </button>
              </div>
              <div id="quiz-results" class="hidden text-center">
                <i class="fas fa-trophy text-yellow-500 text-5xl mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">Quiz Completed!</h3>
                <p class="text-gray-600 mb-4">
                  You scored
                  <span id="quiz-score" class="font-bold text-purple-600"
                    >0</span
                  >/5
                </p>
                <button
                  id="quiz-restart"
                  class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors duration-300"
                >
                  Try Again
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Upcoming Events</h2>
          <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Join us for these exciting events promoting gender equality in our
            school.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Event 1 -->
          <div class="flip-card h-96">
            <div class="flip-card-inner h-full rounded-lg shadow-lg">
              <div
                class="flip-card-front bg-purple-100 rounded-lg p-6 flex flex-col justify-between"
              >
                <div>
                  <div class="flex justify-between items-start mb-4">
                    <span
                      class="bg-purple-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded"
                      >Workshop</span
                    >
                    <span class="text-gray-700 text-sm">Oct 15, 2025</span>
                  </div>
                  <h3 class="text-xl font-bold text-gray-900 mb-3">
                    Breaking Stereotypes
                  </h3>
                  <p class="text-gray-700 mb-4">
                    Interactive workshop challenging common gender stereotypes
                    in academics and careers.
                  </p>
                </div>
                <div class="flex items-center text-purple-600 font-medium">
                  <span>Learn More</span>
                  <i class="fas fa-arrow-right ml-2"></i>
                </div>
              </div>
              <div
                class="flip-card-back bg-purple-600 text-white rounded-lg p-6 flex flex-col justify-between"
              >
                <div>
                  <h3 class="text-xl font-bold mb-3">Event Details</h3>
                  <ul class="space-y-2 text-purple-100">
                    <li class="flex items-start">
                      <i class="fas fa-calendar-alt mt-1 mr-3"></i>
                      <span>October 15, 2025 | 3:30-5:00 PM</span>
                    </li>
                    <li class="flex items-start">
                      <i class="fas fa-map-marker-alt mt-1 mr-3"></i>
                      <span>School admnistration</span>
                    </li>
                    <li class="flex items-start">
                      <i class="fas fa-user-friends mt-1 mr-3"></i>
                      <span>Open Ijabo Grade</span>
                    </li>
                  </ul>
                  <p class="mt-4 text-purple-100">
                    Registration required - limited spots available!
                  </p>
                </div>
                <a href="register.php">
                  <button
                  class="bg-white text-purple-600 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-100 transition-colors duration-300"
                >
                  Register Now
                </button>
                </a>
              </div>
            </div>
          </div>

          <!-- Event 2 -->
          <div class="flip-card h-96">
            <div class="flip-card-inner h-full rounded-lg shadow-lg">
              <div
                class="flip-card-front bg-pink-100 rounded-lg p-6 flex flex-col justify-between"
              >
                <div>
                  <div class="flex justify-between items-start mb-4">
                    <span
                      class="bg-pink-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded"
                      >Panel Discussion</span
                    >
                    <span class="text-gray-700 text-sm">Nov 8, 2025</span>
                  </div>
                  <h3 class="text-xl font-bold text-gray-900 mb-3">
                    Women in STEM
                  </h3>
                  <p class="text-gray-700 mb-4">
                    Hear from successful women in STEM fields about their
                    journeys and challenges.
                  </p>
                </div>
                <div class="flex items-center text-pink-600 font-medium">
                  <span>Learn More</span>
                  <i class="fas fa-arrow-right ml-2"></i>
                </div>
              </div>
              <div
                class="flip-card-back bg-pink-600 text-white rounded-lg p-6 flex flex-col justify-between"
              >
                <div>
                  <h3 class="text-xl font-bold mb-3">Event Details</h3>
                  <ul class="space-y-2 text-pink-100">
                    <li class="flex items-start">
                      <i class="fas fa-calendar-alt mt-1 mr-3"></i>
                      <span>November 8, 2025 | 4:00-6:00 PM</span>
                    </li>
                    <li class="flex items-start">
                      <i class="fas fa-map-marker-alt mt-1 mr-3"></i>
                      <span>Science Center</span>
                    </li>
                    <li class="flex items-start">
                      <i class="fas fa-user-friends mt-1 mr-3"></i>
                      <span>Especially for Ingabo Grade</span>
                    </li>
                  </ul>
                  <p class="mt-4 text-pink-100">
                    Q&A session included - bring your questions!
                  </p>
                </div>
                <a href="register.php">
                  <button
                  class="bg-white text-pink-600 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-100 transition-colors duration-300"
                >
                  Register Now
                </button>
                </a>
              </div>
            </div>
          </div>

          <!-- Event 3 -->
          <div class="flip-card h-96">
            <div class="flip-card-inner h-full rounded-lg shadow-lg">
              <div
                class="flip-card-front bg-indigo-100 rounded-lg p-6 flex flex-col justify-between"
              >
                <div>
                  <div class="flex justify-between items-start mb-4">
                    <span
                      class="bg-indigo-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded"
                      >Awareness Day</span
                    >
                    <span class="text-gray-700 text-sm">Dec 10, 2025</span>
                  </div>
                  <h3 class="text-xl font-bold text-gray-900 mb-3">
                    Gender Equality Fair
                  </h3>
                  <p class="text-gray-700 mb-4">
                    School-wide event with booths, activities, and performances
                    celebrating gender equality.
                  </p>
                </div>
                <div class="flex items-center text-indigo-600 font-medium">
                  <span>Learn More</span>
                  <i class="fas fa-arrow-right ml-2"></i>
                </div>
              </div>
              <div
                class="flip-card-back bg-indigo-600 text-white rounded-lg p-6 flex flex-col justify-between"
              >
                <div>
                  <h3 class="text-xl font-bold mb-3">Event Details</h3>
                  <ul class="space-y-2 text-indigo-100">
                    <li class="flex items-start">
                      <i class="fas fa-calendar-alt mt-1 mr-3"></i>
                      <span>December 10, 2025 | All Day</span>
                    </li>
                    <li class="flex items-start">
                      <i class="fas fa-map-marker-alt mt-1 mr-3"></i>
                      <span>Amphitheater</span>
                    </li>
                    <li class="flex items-start">
                      <i class="fas fa-user-friends mt-1 mr-3"></i>
                      <span>Entire school community</span>
                    </li>
                  </ul>
                  <p class="mt-4 text-indigo-100">
                    Volunteer opportunities available - sign up to help!
                  </p>
                </div>
                <a href="register.php">
                  <button
                  class="bg-white text-indigo-600 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-100 transition-colors duration-300"
                >
                  Volunteer Now
                </button>
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-12">
          <a
            href="auth.php"
            class="inline-flex items-center text-purple-600 font-semibold hover:text-purple-800 transition-colors duration-300"
          >
            View All Events
            <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>
      </div>
    </section>

    <!-- Stories Section -->
    <section id="stories" class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Student Stories</h2>
          <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Hear from your peers about their experiences with gender equality in
            our school.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <!-- Story 1 -->
          <div
            class="bg-white rounded-lg shadow-lg overflow-hidden transform transition duration-500 hover:scale-[1.02]"
          >
            <div class="md:flex">
              <div
                class="md:w-1/3 bg-purple-100 flex items-center justify-center p-6"
              >
                <img
                  src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxMTEhUTExMVFRUXGBcVGBYXFhcYFRUXFRUWFxcXFRUYHSggGBolHRUVITEhJSkrLi4uFx8zODMtNygtLisBCgoKDg0OGxAQGi0lHyUtLS0tLSstLS0tLS0tLS4tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKy0tLS0tLf/AABEIAOEA4QMBIgACEQEDEQH/xAAbAAABBQEBAAAAAAAAAAAAAAAFAAIDBAYHAf/EAEYQAAEDAgQDBgMFBAgDCQAAAAEAAgMEEQUSITEGQVETImFxgZEUMqFSscHR8AcVQuEjM2JygpKy8SQ0ohdDVGNzk6PC0v/EABoBAAIDAQEAAAAAAAAAAAAAAAECAAMEBQb/xAAoEQACAgEEAQQCAwEBAAAAAAAAAQIRAwQSITFBExQiUWFxBTKBMyP/2gAMAwEAAhEDEQA/ANtZKylypZV0rOVRHZegJ+VehqFkoaAkAn5V7lQsNDQF7ZPDV7lQsdRGtUzWJmVehKwokDSpGtKjifZSulVTLkhwkTmSIPi+Mw07c0rwDuGj5neQ/HZY6s/aI657KNgHVxLjz6WCXbY9nSJp1G165nD+0Ka/eZEduo+oJWpwTiyGchpvG88nfKT0DvzsjtJbNQHL0uUAcvbpaDZJnXrHKIBEIKLS5QdIKtjY1OwqNkWtlcEQVbZYkMEijc5PexQuugiMtQv0TXm5Vdrl7mUoNk+UKnVTW0Ckc9U5imihZMWYpKHOknoSwjJhrShtTRFp0Gi0AKbI0FJHLJDSwxkjL5UrK9WxWKr2WtStWY3CnRFZKyv0tNfdXm0TbJJZUiyOFsBgL1Fp6IW0QySOyiyKQHjcRoXtl40JxCawHiFcSYwKWEv0Ljoxp5nr5DdFWrmH7Rqky1YhB0Y1o8i6zj949kpYlYBldU1jy/V193u0b008PBEaLg8Ot2kxJ/s2siUbgxga3YCy9FeRsEkpGuGJEcvBERHclcHW0JF/uKF1vDdTCMzbSs3Ntx10OqPNxB3LdXMOxG5ynRJuHeJEPBfFbi5tPKbg91jj8zTya7qOQP6G+zLjfElJ2c5LRZrtRbkTrtf9WXTeHa4zU0Ujt3N18S0lpPuLqxcmTJHaw7SfMi7XINTFEKaVVTQ0GWw2yeCqs8yrCqKTa2PdBReNAVSOourGZCg2KeIEaKoLhWwop9AUUyMFYtiIjFyqUOJtftzQTiebO7Le2uv8lPgtHYBx2A0WhRSRncm2HbJKl+9GdQvVKZLRoGVamZPdUYhdWo4CqWkXJsirRdD7K9U07/NRw0ZJ1VsWkimabl0S00tgrLZlC+i6KVtKqpbWWx3dD3G6H1ESlqQWqGMOemiq5Fm74IYRqlVt8ERggsE+WAOCLmrAsboCsXPcYpL19S4i9jGB6xMXTpcPI1C59j88bJ6l+YODmxkZSNSYi3fl8hN+mydO+gRW18gVwDdXOaPNw+qqTVLTfUHxBWZxHEo3E90H/N+BH3KthbTI60RIPNrjsL2uCbactdrje+lGSE0rOhjyQbo1oqYxoXC3O+yt0tTCTpK33WOx2mdAR2liTsL3Gm5IHmLDx8EOpsTI0zHyswN/y2t9EMeOclYcmWMZUdWxulElNmtdwBIPXTY218Ub4GZ/wcQ8Xj/5HLG8GYi2WGWE72JGhI1aQe6L222Gi3HBr4/hYmNeCbOdbW9jI7Wx1tqFbB02jJnVpM08FMrLI1R7Y2svY6ghRxZWpIIOYopY2jUlDcUxYMYTfksLX8SzSEtBsPDfVI7QXJG/xKvbHGXX2CwkP7QHNf3m90nSx5eK8ru17C+bMLDfxWRbhzpDZoJ1tfkFORWzsnDOO/EgkbI1Vus0krL8FwZGfrki+Lu7RpZe1xuFHHkdS+PJgqmua6pMYIOq0WJTCOEDa49Vmo8Ljjqg0ctfUc7o3xT3owB4eS0d0Z+rAGnVJBfjD1H+b+aSaiuzuLYwFZjcqj5E1kyxtWbk6L5KYbKsZVBLVoKLC5BDOEmvuhHximgqkdjBvLlVFmChp4C1WmTApr5lLdUFxV2QPenwOTHi6HYrOYnx2OhNiiLdBqaMOaWnYgg+osuFupn/AA8schL3QPbGQeWRhDwB5uJ9F2ztjouZ4w7saypaT3XETjT7YN7HmLkD0KEeHZbGpJo5VV0BebhrWt/XujvClD37AXLiBn0sANX6c/4fcKPGZw91mRMv/iHvlcArLMblpWsApwLN1kA3PPujYb+6OTNujSL8eHbK2XeOMKc+2Vt7a+JAFiPE21t5rA/BuzXbY+ehWwPGUkrmt7AyDyLd/HRVnukilJO1yQDrlB2AJ1slx5nFU0PlwqbtMPcB0rmf0j2hrjYAWscovrp1v9FFwxK4VZc3MOxEsZDtiHPblyj/AAkqalxYvFz5+26HR4oG5A0uMkhLpC617D5dBsDc8zt4pJZG3ZXkioY5L/Dp/wC+G2AJ1JsmYtiWRoLdbrBYhVuBab67onBiTHMGY66J4am+zmbWM4hqZHsuSQPuQ/DqUAXcfqtbPJC6EXssvW0navDYjtufzT2rsnPQUdiMbY8hNx9FQi4ihhZkAufDmTzKz2N6HIT3hy6KhBRG4O+xUeVRfJOjuPD8n9E09QoOIpezYZANllcF4pLGBrhsjdRxDTywlr3AX0sd9U0c2Ny4Yae0zdNieeaM2PecdTzR3iipbGGB57rtD09ViccrY4pIxER3dSBrqPFQ4rizqotzaBvLxVk88Y8lSg2Hu3pP/L9klm/hvEJKr3i+g+i/s7XTTvIu4WVhj1jWcUvBu+Mhp53H1R2jxRj23BCtcCyORMMxPVCteBIGnmoHY1E3dwWJ4u4qvI3sQXFu9vHoka28jOao24GaXKNkVZRhco4e4jkMhMhA6AnbzXRsKx+J9gHgnzQdtWiQkn2FOzsoZH23Vy4KE49UZW6BKmWSXBdhkJ2Wd/aDVOjh7QWu0g6+BQWPieeB/eic+PfM0ageI6LzE6v949zK5sWhJILQ7wUf4K3L40a4Yk1sDXFwuQPryCEcTNbNSy5dXsAftsAe8L/3bn0QaLD/AIN7ZJ5XPhboL/wX2Om/S61MOI08o/onNN9DYjW/IhDvsaM+TiVS8My9Cbk67Dy1Vuq4i7Q5GU7nA2ALwW5r6C17Ae5V7jDB/h5iwat0ezqGu5HxG3og8nEE0ejdulh+Kp6OlGW79D2Yi+F3/Ku1/haS5wtpu0m3soMSxMySi8b2ciHi3oDzUcnEdQ/Sx+g+5SxZ5SC/Zuvsg3wO+HwwhhzbNd/dP/UMo+9WocEjjb2rnXdvvrdW+HGsdFNfUm1j48rKlW0zid9Eknxtsw55XMDYjXlzrBeUNWc1iiLaAb2Kr/ANDrkFDdGqMrHz1btmk289FUpMXnp3lze9m0INz6q46QDZqhlD36NZ9EYya6RNsn4ImudI8ySbnVOkxBoNgm1FPKGatWbqZ3NNlK3diSxyvk19NibeanqhHvffxWZw6ifIAdbLTDDGgC6qcUnwyyOORWibFe41UnwLnOs3QWvdOZRsabq0ay5FjayeCgrbuxninfBS/dcnU/VJWu3d1KSt9TH9E9GYVp6DEXx95rLdHCxPqE7he8cjmThzB03ZfwK6w2IbWFlWqMNiIJLRda06ZW8f0ZSemiYHFoLrjfcFZuso4IY3PDTcnTrc9F0GkwtjQ7oSn1mFwOaMwCLaBsZk+A6SCUHtGDPfUOHLkQea3TcDp22Ia0EcwLIDiVTT0zb6N8t/RZat48eQQ0E9D+apnNLyWR44aOo9uxul1VqKuFxykjVcbk4mq5DpceSgAqpH5y85uRVbyRRYtz8HZ6vsGtObLYgDW3JYnHOI4mtcyIAnkRsLLMVFBVTWzyuI6FOdgbgRrdVzzUuCOMn4LNLxOX3jqPltoQL69ChYrAycviBDc1xb8uiJzYESBYaohhuHNaLOaCVRLUdFXp26YO4orjU9nLlykNyH/Cb/AP2+ixuMSOidqL9CP1oV0LGWsczufwuLXW5GwP4/RYjHocwC0p2k5HRxJqPBnDix5IhT1b5AGDQH5jzPh5IbFQa6o3QQWRbSHSk+za8IQjK9n9kEeh1RoULTugfDVR2bw709+RWixGohYA4yNYHHLlcdbnp1Hjy5rPmTfySsryYknuZA6mj6KpJTx3+UeyK/DNtcG/qmhjDusTz0JvS6A5hZfRqToy06M06ou5kYV9sjC0CynuX2T1Y9GOxOilcO63QoQOG82rm6rpRaCNFSlsDsgtUUSnG7MlFhhY2wCbLA+2xWqJBOoUzY2HWwQeooMcqS6MOcLkcOilw/huQ3LjYLVSNF9FJ8UALKS1Uq+InqWzNfuRyS03bBJU+5mH1ZGzdXMay9xssxiHFsYOjlk6lkhbYOdbpc29kPGFuO67Xu0DirbNPinF2aO0d7/RDKriKaSMNFwet/wUdPhzVfbRsaqJ638iqUTO1Ic6xe5zvMrwho5LTtjjI1AUjsPjeNlm93G+R1mX0Z2lq2DSwVu7ydBoidHgkbXEq0+VjLnQAaknQAeJQeojfHIXl+ijTMfbUKWaJwF0GxPjNoB7ENcBe7zfKLdBuVnGcUTuDnPkOXewAaLeFhdboaPNkXypL8i+vVmkxnimKlADjnkOzBv/iPJZ+bi2peM2YR31DGgaA83OdqT7eSylPP2srpZLuc4k3J2CndLrc8+XQdFt0+jxY1dW/yVzlJmw4Lqc7Z4nOJeXCUAnU3blcR11AJ81BjNC6+xWQNQQ4OYS1wNwQbEHqCEYg4zmAtKxsnj8rj520PshnxSbuJt02eCjtmT0uEPJvYo1QYK4kXQSTjx1rNpmjzeT9AAhdbxLVTaGTI0/ws7o9TufdULDkffBolqcMeuTf1eKU1MC0uzyfYZqb/ANo7N9dfBY/Ea90j+0lPQNaNmgnYIFGbD7l5M45QfH8vyWvHijD9mHNnlk76NDS1z43hzH2N7Gx3APMeXVaAcSBwBIty0NtvNYiaTvaaE7+Q/X0TpakiMAaEmwPS+5TZMWPJ/eNmdWujo1JjELiB2gB6HQouyfm0hw6g3HuuR0swZt/Mo7hWKmN2cXPVt/nHl9rp/Nc7UfxsWrxun9eCHR46stFyo2YgCblD3VTXtBBuCAR4gqlUT20C4ihzTQHCd0F21oLrJlVVgaAoI3EgN90PqMV1utDwthUQ2K8g6qXts2qCQ4gH6K02cAJHCn0JKNPhhT4lJBPiD1SU2g5DZkytsvWzGyVQEgywS7W1yBohdcFWI2uKidML2UzJrJap8gUl5JZIdFLCbKHPovTUhGUbCpJMtyOsN1zjHcadM5zQ45L6DYWHMjqVqOKqwsp3ci+zB67/AEB91zWaQtObfr4hdj+LwKMXla56Q6+TsVTLo5o0By/jdNxCe0VgdTb0HL8VHLqdNjlI+qpzavPS5Po3Qfiuq2OkXKVtm+J+5TW2TacX1/Vk926K6AQu3UZYpZAnBAJBkUjItgpQ1e7C6lEIw258AmzjuFWImWCiey4cFCDI35vYH1BN0xzru6gaDzPJRsNrev4JQOPLc3N+g6+yASfPbXd3Tk1TwGQ65rel1UjsTYbfVx6lWe25DbmVAGpwiucY8pILmn3HI287/RXIY5JfBCuGo+0cG3sXAi/lcn7lrqOGNlw5+o8Vx9ZjksjcEWxhOS4AE2HuZe+qz89K8tcdd10Ptody4EKi6siDXZWgqqHq+Qx0uRmawuB4AuCT5IzQ4bK4E208Vaocda7uMi231TKnisNd2fy30uE3pNvksjo+blI8/dT/AOz7pKH4x32/uXqHpL7LvZQDPxAtdRSVYOl0CGKDIo31YtcFScaRznG1QXlmA2T2TG11m34idVHTYq6/hzWL0mzO8bNe2rta6nkfexagkVaHEdEUgkHJVN0+QVXZneNa0ns4+gLz6mw+4+6x0sndKL8SVOeokN9Llg8m6fggT3i9j6FepwQ2Yox/BoguCOml3HTUfVMjbd3nb9e6hPdLh4K5AO8nRYwg3ZNSDtE0OT2KJxUcR09U2Vy8iOilkLYXmW5DR+iUxrkW4Yw91RVRxtNrm7nEBwaxou4kHTbbxIUI/wACgwiUuaC0jM4tI0DgGWzGx05m3Wyfj2DGBoeCXau1sA0a2aPF29+S6RUUc0TniGOMxgAZpA0ts42GUu2s35tbfMbbBOpXkNmgqHROhHeuBo7PqXk6jLve/NWP09tp2ZIzzeolJV2uv35/w4bUOFrjxPlomNeQLDd2g8kU4nwb4eofGD3LB7Tr8jr6a8wbt9EIjBJJFunhboFQ+zaui3Gf4W783fgFLt3R/uomPc0Xc6w5Bul/AKzT3fqRYcv90QBzhkHtGDnf1+Uj80VmppQ53cJuVQ4OI+Lh8z/pcughpLjssWqntl/h0NJC4P8AZjqPB5HmxBapnYE6E5sxIvqFsAdNlFUxgja6yrJa6NHptS/ADdRC7XMBF91QxTAWuNwNeq1URsNQvJADqkUmW7U+TH/uF/VJbHK3qvVN0g7Uc6fhkhtb2ToqRwNiCtBU4iWkkDltcBUsJxAykggAkp2nJd8HMeGD4TBnwhL7AHXTZFGcOPZra4PgtRQzwR2aWjN+tynVmMDcDZZsnx6KnCEeG+TFS0ErXfKbeSv4ZK+9i38vdHZeI2Fluz1UNRjAZA4llu4QDpuRYfUhFYFkdBlpYVbkcvneSSTuTf8AFQStzC6ndqoQdwvQszoo1G3jsrkA59VXrLWXtFNpZJ5G8Fxp0KYJF4w6lMB1TAHHUqRqiaFKVCHpNlqOAq9zKh0TZOzdKA1rj8l2guAcNd9gbHpzWUldsvDKWkEGxFiCNwRsQeSH7Jz4Ox1ONTsIglIu+47Ro7rQQBe2XvW1NtOSE8UUUDoozTvD33EZBPfeXfK43tre48rdEIw3jlkkYZVxkkf94wDpYEi4LT4i+uoAKbX8Z00TSadkkkljZ0l8o3G5JOxI0AuNLqyO2NOPH3+TPOMsm5TV30/oE8aSB9QI2nN2bGRF3Utu4n/qHqChracMbqPIDclMw6oL2lzrF5c4uJ5kkknw3TnveTobBL3yX1XB5HRlxzv9B4dApah2zRskbtF3G5Ow/FeQyA663UIFuF22qYiDpmA8de7+JXRTAWkkLnvDx/4iE20zs/1NXUvh82my5usdSR09Eriwa6axHikXEkWKLw4WBvqpmUI+yse420DnR3bqPopYacbWRZtLovXUoQtk4KHYN6fQJKz8KOqSlh2mHlwMuT8P4fEbsy0ReFYpGeC8/p9Znctq6OHBvwB67DcwuBqn0eCtLbu3R8tA1doFBU4lCxt73B6aralnny+i/HpZTe4DyYIDewWR44vExkPW7yPDVrR/q9l0iknu3MNvFcq49rhLVPIvZtmb/Zvf6krq/wAdpprIpzfQufHsjy+TMXPT9eqilaQb2Psnkefv/JMeB19/zXcMpSrHaKrA62qszsLiGgXJNgBrfyRvDeDah1icoB5ak+wGvoqpP5FsYva2DGO26FeE6rSVXCjIsre2cZXAuYwR3zWvoLuFum+l0NxPAKiEnNE8t+2Gkt8zpp6p9y6ESbVpcFKNOTGlelMKMmKY86JzyoydCgMeB2igldoU950TWRFxsBfmeVh4nklYUX8La5rSCCNehvt/JFC7KLka8hz9RyQ3s5XDvTW8GnT1UbHTsOjgfMpk6FassuBcbu/JSMiv8vtz9ualgrGuFnts4fZN7+IXjpGbtN9PUDyRIT4TOWzRm+mdvpqF2SeX71xvCDeZjdHf0jR/a1cAu3Bzc2oXN13cTp6DqX+DPirAaFSmtN9Gn2TpJ2DQbqSmqLjQLCbieAki6hL9d09zzZU+wdfS9kQUXbBJVbO6FJEFMCPk0HdIvpsrVFRTtu4PFuiWKSnsy2wB63WXlxaWIgOkzA8tE2PTYof1RlWKMekafEpZAQx1i12hUPwMcTBYab2Ko0lW2RpLjYjYKCWiqJCSH9zkOaZyXVGhJoN4bUMmcW3t0HIrCYVgTXRl9S0ulc+TMMxDW5ZHNs0Aj7O/itxh+EFmV9+8PPZUcXmvK4u9fZX4ZUmirJFOaZmpOGac7NLT4Od+JIWdxvht0YJY/MOjrAgdbjQ/RbltS0HdSVdMyVhB6bq1ZJLpizwQkujnXCFBeYuePlOW3TmSuqUj6SLI9ze0kILTdt2gPGZrQPAN/wCrqVzwUc1K8gtLmF1w8Dl/a6K3LxSWta1rWFzfkeczizS2jbkZgLa2voE0J/JtmfNi/wDNKIdrZ2txEgDutaWg7n5t7nfndaVjrrlfD9Zlke95JcXHyt1HmtdFi7XbFZ8k/mzbpsf/AJJB2qwyCX+sijd5tBPvug1VwJSu+UPZ/debezrqzBiQ6q9FiIUWZryPLTxl2jKz/s3YfkneP7zQ77iFTP7M3/8AiW/+0f8A9reivHVSfGBWevL7KnpIfRz3/sydpepFvCL83olSfs+Y0Ze2d1PcbqfG91q31wVd1bdT15fZPaQ+gBJwJHyldfxaw/cAg+I8ITsF43RyemQ+xuPqtu6YnZKJjidUyzyFekx/RyCtoZ2H+kjc0Dq3u/5hopKO502/XIrqtaQARoVzPiunbCe0i7tzaw2vqdtuSshnt00Zsuk2xuLLGH3bIwk6B7eQFiHX8v0F18nva/euFYdixkd2b23c6waWAkl1xYFovf0XcBSkkm58lm1z/q1+S/QLiS/RK+jv3g6y97R4ItqvYW92x35JzGu5rEbSw+YqyKkgahCnyObcKpH2p3JRsFB34sdEkJ7KTqkiSkZ6ZksQySvLrjS3PzKgk4aE7Q+5bb3R5sevfBPnurLJQBbW3T/ZW7voq2uqZUiwRoY1vTn5K/T4U9o0fp0UkUYtcXH0Xk9NJsHaH2Cq3WPtoUTHXsToOizuLlnbOB0BP3gLUUUYbcE3WI4zmDKjTQFrT9LfgrsPYmTg9fTgcrpjqstGjChsGLK4zEx4Kx8DKmXWVxcLGM+qz+L8NCS7mjKfb6hGY8UHOytxYkzml30M8alwc3n4fqGnQEW2Jdc/QBOidUxfO3MPDQ/kuk/GRFRyyQuGwReW+0LHTbf6tmRocVa7S9j0Oh9kYimJUVfhED+gPhyQ3sZIvlfmHjv7qtpPotTlHsPsqLaKZtagceJA6HdPNWEEHcHPjF62pCz3xqjkrSeaahXOjVR4gGp8uN6cgsaa4qrNX6p0iuU0aOoxIuRPBcBiqITJNE2QZ+7m5ZRqR6n6LJYdmkeGN1c42AXTaaleImwhp7Notfm47uPqblJmlt6Bj+XfRDh2ERQAuhgiZ4ta259d1bjfMT3WgeadSxFosSQPFEYpmZbhyzW2+S7hLhDI5SB3maqR0zPsm/kov3g0tPgmQSg6/ginwK0TmDN4KQUYtq5RxydQmTxk7aog5H/Dj7QXqqdk77KSJKEbuN3AKSR7RYtbdeUrGEE3N1RM5zGx0/XRAZIkq88xIb3B4bq4ykMcbbXeeZO6gpoj8wdun1FQ9gynY8woB/QySPTTQrLcYYHJUZXxEF7RlIJtmG4seoufdaVkZcQ4E221Snpe9bNvyUUmnaYXFNUzlkvDNa0X7Fx/ulrj7NJKphz4zZzSD0IIPsV14wPivlFydlEysDm9nM0X6uFx9U/rP6E9JeGctZWdVKKoLMHEZJJ35XWaXOcBYWDS4kAaaDUBTVtS9oJB2tyWz28mrMq1cE65NK2oH2intmb1KxH71ltuPZRuxGU/x/QKv28iz3sF4Z0JlSwb/evJa6O3Jc5dVSHd7vcqJ1zuUVpX9kf8gvETaVWJQc3t9P5IdLjcQ+XMfIfms5lXuVWLTLy2US1sn0kHHY837LvoFZfikYjD893E/wBWAcw21J2H8lmbL0hM8ERFqp82GXY5e9mba6n+SgbiZc4Xa0C+u97KhTDvAHY6e+i9Y2x15J1jivBU8035O3cN4PFA1r2sLpCxuZ5N9SATl5ALUUkrthqstwXK6WkieDsMjvNnd+oAPqtRAw20Nly5p72mdaLTgmiOao3zjUeyqiYPIAFirMoaDqblSOiYNbJKosPIoS0W0UsbreK8tqNDZemRt7DT0RbFJxXM2svWVbSNBZQgs5kKIVQudrDkiKXe3HRJVPj2/ZSRJRUoNj5fgqmHfxJJIDhWDZR4h/CkkggPsfS7BVn/ANaPNJJKMglLyQLFP4vL8EklCI4NhHzny/EK9iezkkl310ee8gePY+X4prF6kkGEV6kkoQSSSShBFeL1JQh4zdWJfnd/eP3lepKEOt/sp/5R/wD6rv8ARGtn/EEklytR/wBWdjT/APJEE3zFWjsPRJJUsuL7dgq1SvUkRADU/wBYVJHyXqSLHLiSSSIp/9k="
                  alt="Student"
                  class="rounded-full h-32 w-32 object-cover border-4 border-white shadow"
                />
              </div>
              <div class="md:w-2/3 p-6">
                <div class="flex justify-between items-start mb-2">
                  <h3 class="text-xl font-bold text-gray-900">
                    Mugisha Djibril
                  </h3>
                  <span class="text-sm text-gray-500">Class of 2028</span>
                </div>
                <p class="text-gray-600 mb-4">
                  "The gender equality club helped me find my voice and stand up
                  against stereotypes in our robotics team. Now I'm proud to be
                  one of the lead engineers!"
                </p>
                <div class="flex items-center text-purple-600 text-sm">
                  
                </div>
              </div>
            </div>
          </div>

          <!-- Story 2 -->
          <div
            class="bg-white rounded-lg shadow-lg overflow-hidden transform transition duration-500 hover:scale-[1.02]"
          >
 
        
               <div class="md:flex">
              <div
                class="md:w-1/3 bg-pink-100 flex items-center justify-center p-6"
              >
                <img
                  src="data:image/jpeg;base64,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"
                  alt="Student"
                  class="rounded-full h-32 w-32 object-cover border-4 border-white shadow"
                />
              </div>
              <div class="md:w-2/3 p-6">
                <div class="flex justify-between items-start mb-2">
                  <h3 class="text-xl font-bold text-gray-900">
                    Fille Niyogisubizo
                  </h3>
                  <span class="text-sm text-gray-500">Class of 2027</span>
                </div>
                <p class="text-gray-600 mb-4">
                  "The 'Understanding Gender' course completely changed my
                  perspective. I now feel more confident expressing my true self
                  at school."
                </p>
                <div class="flex items-center text-pink-600 text-sm">
                  
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- <div class="text-center mt-12">
          <a
            href="#"
            class="inline-flex items-center text-purple-600 font-semibold hover:text-purple-800 transition-colors duration-300"
          >
            Read More Stories
            <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div> -->
      </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-16 bg-purple-600 text-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-6">Inform Us to make you feel valued.</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
          How does this website help you daily and what do you 
          see that can be improved to make it more interesting ?
        </p>
    </form>

        <p class="text-purple-200 text-sm mt-4">
          We respect your privacy. This is anonymous.
        </p>
      </div></br></br>
      <form
          class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto"
          action="db.php"
          method="POST"
        >
          <input
            type="text"
            placeholder="Your perspective on this program....."
            class="flex-grow px-4 py-3 rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-300"
          />
          <button
            type="submit"
            class="bg-white text-purple-600 px-6 py-3 rounded-md font-semibold hover:bg-gray-100 transition-colors duration-300"
          >
            Submit
          </button>
    </section>

    <!-- Footer -->
    <section  id="footer" >
      <footer class="bg-gray-900 text-white pt-12 pb-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div>
            <h3 class="text-lg font-semibold mb-4">Equal Voices</h3>
            <p class="text-gray-400">
              Promoting gender equality and inclusion in ASYV high school.
            </p>
            <div class="flex space-x-4 mt-4">
              <a
                href="#"
                class="text-gray-400 hover:text-white transition-colors duration-300"
                ><i class="fab fa-facebook-f"></i
              ></a>
              <a
                href="#"
                class="text-gray-400 hover:text-white transition-colors duration-300"
                ><i class="fab fa-twitter"></i
              ></a>
              <a 
  href="https://www.instagram.com/agahozoshalom/" 
  target="_blank" 
  rel="noopener noreferrer" 
  class="text-gray-400 hover:text-white transition-colors duration-300"
>
  <i class="fab fa-instagram"></i>
</a>

<a
href="https://www.linkedin.com/company/agahozo-shalom-youth-village/"
target="_blank"
rel="noopener noreferrer"
class="text-gray-400 hover:text-white transition-colors duration-300"
>
<i class="fab fa-linkedin-in"></i>
</a>

            </div>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
            <ul class="space-y-2">
              <li>
                <a
                  href="#home"
                  class="text-gray-400 hover:text-white transition-colors duration-300"
                  >Home</a
                >
              </li>
              <li>
                <a
                  href="#about"
                  class="text-gray-400 hover:text-white transition-colors duration-300"
                  >About</a
                >
              </li>
              <li>
                <a
                  href="#courses"
                  class="text-gray-400 hover:text-white transition-colors duration-300"
                  >Courses</a
                >
              </li>
              <li>
                <a
                  href="#events"
                  class="text-gray-400 hover:text-white transition-colors duration-300"
                  >Events</a
                >
              </li>
              <li>
                <a
                  href="#stories"
                  class="text-gray-400 hover:text-white transition-colors duration-300"
                  >Stories</a
                >
              </li>
            </ul>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-4">Resources</h3>
            <ul class="space-y-2">
              <li>
                <a
                  href="https://www.researchgate.net/publication/380366133_Gender_Equality_and_Rights_An_Analysis_of_Progress_and_Challenges"
                  class="text-gray-400 hover:text-white transition-colors duration-300"
                  >Research Papers</a
                >
              </li>
              <li>
                <a
                  href="https://genderequalityinschools.org/useful-resources/"
                  class="text-gray-400 hover:text-white transition-colors duration-300"
                  >Educational Materials</a
                >
              </li>
              <li>
                <a
                  href="https://www.unhcr.org/media/unhcr-gender-equality-toolkit"
                  class="text-gray-400 hover:text-white transition-colors duration-300"
                  >Gender Equality Toolkit</a
                >
              </li>
              <li>
                <a
                  href="https://www.unicef.org/gender-equality"
                  class="text-gray-400 hover:text-white transition-colors duration-300"
                  >Other resources</a
                >
              </li>
            </ul>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-4">Contact Us</h3>
            <address class="not-italic text-gray-400">
              <p class="mb-2">Agahozo-Shalom Youth Village</p>
              <p class="mb-2">Rwamagana, Rwanda</p>
              <p class="mb-2">Email: gender@asyv.org</p>
              <p>Phone: +250 712 345 678</p>
            </address>
          </div>
        </div>

        <div
          class="border-t border-gray-800 mt-8 pt-6 flex flex-col md:flex-row justify-between items-center"
          
        >
          <p class="text-gray-400 text-sm mb-4 md:mb-0">
            © 2025 Equal Voices. All rights reserved.
          </p>
          <!-- <div class="flex space-x-6">
            <a
              href="#"
              class="text-gray-400 hover:text-white text-sm transition-colors duration-300"
              >Privacy Policy</a
            >
            <a
              href="#"
              class="text-gray-400 hover:text-white text-sm transition-colors duration-300"
              >Terms of Service</a
            >
            <a
              href="#"
              class="text-gray-400 hover:text-white text-sm transition-colors duration-300"
              >Cookie Policy</a
            >
          </div> -->
        </div>
      </div>
    </footer>

    </section>
    <!-- Back to Top Button -->
    <a href="#home">
      <button
      id="back-to-top"
      class="fixed bottom-8 right-8 bg-purple-600 text-white p-3 rounded-full shadow-lg opacity-0 invisible transition-all duration-300 hover:bg-purple-700"
    >
      <i class="fas fa-arrow-up"></i>
    </button>
    </a>

    <script>
      // Mobile menu toggle
      const mobileMenuButton = document.getElementById("mobile-menu-button");
      const mobileMenu = document.getElementById("mobile-menu");

      mobileMenuButton.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
      });

      // Animated counter for stats
      const studentsCount = document.getElementById("students-count");
      const eventsCount = document.getElementById("events-count");
      const coursesCount = document.getElementById("courses-count");

      const animateCounter = (element, target) => {
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
          current += increment;
          if (current >= target) {
            clearInterval(timer);
            current = target;
          }
          element.textContent = Math.floor(current).toLocaleString();
        }, 20);
      };

      // Start counters when stats section is in view
      const statsObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              animateCounter(studentsCount, 1250);
              animateCounter(eventsCount, 42);
              animateCounter(coursesCount, 15);
              statsObserver.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.5 }
      );

      statsObserver.observe(document.querySelector(".bg-white.py-12"));

      // Quiz functionality
      const quizQuestions = [
        {
          question:
            "What percentage of countries have reached gender parity in education?",
          options: ["25%", "50%", "75%", "Less than 10%"],
          correct: 3, // Index of correct option (0-based)
        },
        {
          question: "Which of these is NOT a common gender stereotype?",
          options: [
            "Boys don't cry",
            "Girls are bad at math",
            "Women make better leaders",
            "Men should be the breadwinners",
          ],
          correct: 2,
        },
        {
          question:
            "What year did Rwanda achieve the highest percentage of women in parliament worldwide?",
          options: ["2003", "2008", "2013", "2018"],
          correct: 1,
        },
        {
          question:
            "Which of these is an example of gender bias in the workplace?",
          options: [
            "Equal pay for equal work",
            "Assuming women will take maternity leave",
            "Blind resume screening",
            "Gender-neutral job descriptions",
          ],
          correct: 1,
        },
        {
          question:
            "What is the term for someone who supports gender equality but may not experience gender discrimination themselves?",
          options: ["Activist", "Ally", "Advocate", "Supporter"],
          correct: 1,
        },
      ];

      let currentQuestion = 0;
      let score = 0;
      const quizContainer = document.getElementById("quiz-container");
      const quizResults = document.getElementById("quiz-results");
      const quizQuestion = document.getElementById("quiz-question");
      const quizNext = document.getElementById("quiz-next");
      const quizScore = document.getElementById("quiz-score");
      const quizRestart = document.getElementById("quiz-restart");
      const quizProgress = document.querySelector("#quiz-progress div");

      function loadQuestion() {
        if (currentQuestion >= quizQuestions.length) {
          // Quiz completed
          quizContainer.classList.add("hidden");
          quizResults.classList.remove("hidden");
          quizScore.textContent = score;
          return;
        }

        const question = quizQuestions[currentQuestion];
        quizQuestion.innerHTML = `
                <p class="font-medium mb-4">${question.question}</p>
                <div class="space-y-3">
                    ${question.options
                      .map(
                        (option, index) => `
                        <button class="quiz-option w-full text-left px-4 py-2 border border-gray-300 rounded-lg hover:bg-purple-50 transition-colors duration-300" data-index="${index}">${String.fromCharCode(
                          65 + index
                        )}) ${option}</button>
                    `
                      )
                      .join("")}
                </div>
            `;

        // Update progress bar
        quizProgress.style.width = `${
          (currentQuestion / quizQuestions.length) * 100
        }%`;

        // Reset next button
        quizNext.disabled = true;
      }

      // Event delegation for quiz options
      quizQuestion.addEventListener("click", (e) => {
        if (e.target.classList.contains("quiz-option")) {
          // Remove selected class from all options
          document.querySelectorAll(".quiz-option").forEach((opt) => {
            opt.classList.remove("bg-purple-100", "border-purple-500");
          });

          // Add selected class to clicked option
          e.target.classList.add("bg-purple-100", "border-purple-500");

          // Enable next button
          quizNext.disabled = false;

          // Store selected answer
          const selectedIndex = parseInt(e.target.dataset.index);
          const question = quizQuestions[currentQuestion];

          // Check if answer is correct (for later scoring)
          if (selectedIndex === question.correct) {
            e.target.dataset.correct = "true";
          } else {
            e.target.dataset.correct = "false";
          }
        }
      });

      quizNext.addEventListener("click", () => {
        // Check if selected answer was correct
        const selectedOption = document.querySelector(
          ".quiz-option.bg-purple-100"
        );
        if (selectedOption && selectedOption.dataset.correct === "true") {
          score++;
        }

        currentQuestion++;
        loadQuestion();
      });

      quizRestart.addEventListener("click", () => {
        currentQuestion = 0;
        score = 0;
        quizContainer.classList.remove("hidden");
        quizResults.classList.add("hidden");
        loadQuestion();
      });

      // Load first question
      loadQuestion();

      // Back to top button
      const backToTopButton = document.getElementById("back-to-top");

      window.addEventListener("scroll", () => {
        if (window.pageYOffset > 300) {
          backToTopButton.classList.remove("opacity-0", "invisible");
          backToTopButton.classList.add("opacity-100", "visible");
        } else {
          backToTopButton.classList.remove("opacity-100", "visible");
          backToTopButton.classList.add("opacity-0", "invisible");
        }
      });

      backToTopButton.addEventListener("click", () => {
        window.scrollTo({
          top: 0,
          behavior: "smooth",
        });
      });

      // Smooth scrolling for anchor links
      document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
          e.preventDefault();

          const targetId = this.getAttribute("href");
          if (targetId === "#") return;

          const targetElement = document.querySelector(targetId);
          if (targetElement) {
            window.scrollTo({
              top: targetElement.offsetTop - 80,
              behavior: "smooth",
            });

            // Close mobile menu if open
            if (!mobileMenu.classList.contains("hidden")) {
              mobileMenu.classList.add("hidden");
            }
          }
        });
      });

      // Text typing animation
      const element = document.getElementById("animated-text");
      const fullText = "Building Gender Equality in ASYV";
      let isTyping = true;
      let index = 0;

      function type() {
        if (isTyping) {
          // Show text letter by letter
          element.textContent = fullText.slice(0, index + 1);
          index++;
          if (index === fullText.length) {
            // Pause before erasing
            setTimeout(() => {
              isTyping = false;
              index = fullText.length;
              type();
            }, 1000); // 1 second pause at full text
            return;
          }
        } else {
          // Erase text letter by letter
          element.textContent = fullText.slice(0, index - 1);
          index--;
          if (index === 0) {
            // Pause before typing again
            setTimeout(() => {
              isTyping = true;
              index = 0;
              type();
            }, 500); // 0.5 second pause at empty
            return;
          }
        }
        // Continue typing or erasing
        setTimeout(type, isTyping ? 100 : 50); // Adjust typing speed here
      }

      // Start the animation
      type();
    </script>
  </body>
</html>
