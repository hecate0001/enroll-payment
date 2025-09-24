<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Student Dashboard</title>
</head>
<body>
    <div class="relative min-h-screen w-full bg-gray-900">
        <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-5 pointer-events-none bg-fixed"></div>

        <div class="relative z-10 flex min-h-screen">
            <!-- left -->
            <aside class="w-80 bg-gray-800 text-white border-r border-gray-700">
                <div class="flex p-6 items-center">
                    <img src="img/bg-main.png" alt="Logo" class="w-24 h-24 mb-4 mr-2"/>
                    <h2 class="text-xl font-bold mb-6 pt-1 text-yellow-300">National College Of Science And Technology</h2>
                </div>
                <nav class="flex flex-col">
                    <a href="student.php" class="text-xl text-yellow-300 hover:bg-yellow-300 hover:text-gray-900 font-semibold pl-8 p-3">Dashboard</a>
                    <a href="accountabilities.php" class="text-xl text-yellow-300 hover:bg-yellow-300 hover:text-gray-900 font-semibold pl-8 p-3">Accountabilities</a>
                    <a href="grades.php" class="text-xl text-yellow-300 hover:bg-yellow-300 hover:text-gray-900 font-semibold pl-8 p-3">Grades Viewing</a>
                    <a href="curriculum.php" class="text-xl text-yellow-300 hover:bg-yellow-300 hover:text-gray-900 font-semibold pl-8 p-3">Curriculum</a>
                </nav>
            </aside>

            <!-- main-->
            <main class="flex-1 p-10 text-white overflow-y-auto">
            <div class="flex-1 flex items-center justify-center relative">
                <div class="relative z-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 w-full max-w-6xl p-10">
                    <div class="bg-gray-800 rounded-2xl shadow-lg p-10 flex flex-col items-center border-2 border-gray-700 min-h-[180px]">
                        <span class="text-5xl font-extrabold text-green-400 mb-4">0</span>
                        <span class="text-xl text-gray-200">Accountabilities</span>
                    </div>
                    <div class="bg-gray-800 rounded-2xl shadow-lg p-10 flex flex-col items-center border-2 border-gray-700 min-h-[180px]">
                        <span class="text-5xl font-extrabold text-red-400 mb-4">₱0</span>
                        <span class="text-xl text-gray-200">Balance</span>
                    </div>
                    <div class="bg-gray-800 rounded-2xl shadow-lg p-10 flex flex-col items-center border-2 border-gray-700 min-h-[180px]">
                        <span class="text-5xl font-extrabold text-red-400 mb-4">0</span>
                        <span class="text-xl text-gray-200">Enrolled Subjects</span>
                    </div>
                </div>
            </div>
            </main>

            <!-- right -->
            <aside class="w-80 bg-gray-800 text-white p-6 border-l border-gray-700">
                <div class="flex flex-col items-center text-center">
                    <img src="img/bg-main.png" alt="Profile" class="w-24 h-24 rounded-full mb-4 border-4 border-gray-600" />
                    <h2 class="text-xl font-semibold">John Michael Bombales</h2>
                    <p class="text-gray-400 mb-4">BSIT-31M1</p>
                    <div class="space-y-2 w-full">
                        <button onclick="window.location.href = 'profile.php';" class="w-full bg-yellow-500 hover:bg-yellow-600 text-gray-900 py-2 rounded font-semibold">View Profile</button>
                        <button class="w-full bg-gray-700 hover:bg-gray-600 text-white py-2 rounded font-semibold">Logout</button>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</body>
</html>