<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <title>Transactions</title>
</head>
<body>
    <div class="relative min-h-screen w-full flex bg-gray-900">
        <!-- Sidebar -->
        <aside class="w-90 min-h-screen bg-gray-800 border-r border-gray-700 flex flex-col z-20">
            <div class="p-6 flex-1 flex flex-col">
                <h2 class="text-2xl font-bold text-yellow-500 mb-8">Admin Panel</h2>
                <nav class="flex flex-col gap-4">
                    <a href="dashboard.php" class="text-yellow-300 hover:text-white transition">Dashboard</a>
                    <a href="applications.php" class="text-yellow-300 hover:text-white transition">Applications</a>
                    <a href="transaction.php" class="text-yellow-300 hover:text-white transition">Transactions</a>
                    <a href="enrolled.php" class="text-yellow-300 hover:text-white transition">Enrolled Students</a>                    
                    <hr>
                    <h2 class="text-2xl font-bold text-yellow-500 mb-6">Programs</h2>
                    <a href="courses.php" class="text-yellow-300 hover:text-white transition">Courses</a>
                    <a href="subjects.php" class="text-yellow-300 hover:text-white transition">Subjects</a>
                    <a href="sections.php" class="text-yellow-300 hover:text-white transition">Sections</a>
                </nav>
                <!-- Logout button at the bottom -->
                <div class="mt-auto pt-8">
                    <button
                        onclick="window.location.href='logout.php';"
                        class="w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow transition"
                    >
                        Logout
                    </button>
                </div>
            </div>
        </aside>
        <!-- Main Content -->
        <div class="flex-1 flex justify-center relative">
            <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
            <div class="relative z-10 w-full max-w-7xl p-6">
                <h1 class="text-2xl font-bold text-white mb-6">Transactions</h1>
                <div class="overflow-x-auto overflow-y-auto max-h-[600px] rounded-lg shadow">
                    <table class="min-w-[900px] w-full bg-gray-800 text-white border border-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Name</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Transaction Number</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Payment Type</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Amount</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Payment</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Change</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Date</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Example row, repeat as needed -->
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">OR-0001</td>
                                <td class="px-4 py-3 border-b border-gray-700">Tuition Fee</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">3000</td>
                                <td class="px-4 py-3 border-b border-gray-700">0</td>
                                <td class="px-4 py-3 border-b border-gray-700">2025-07-20</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Completed</span>
                                </td>
                            </tr>
                            <!-- End example row -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Main Content End Bitch -->
    </div>
</body>
</html>