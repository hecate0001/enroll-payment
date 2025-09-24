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
    <div class="relative min-h-screen w-full flex flex-col bg-gray-900">
        <div class="p-1 flex justify-end">
            <button onclick="window.location.href='logout.html';" class="py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow transition">
                Logout
            </button>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex justify-center relative pt-10">
            <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
            <div class="relative z-10 w-full max-w-5xl p-6">
                <div class="flex align-center justify-between pt-6">
                <h1 class="text-2xl font-bold text-white mb-3">Registrar</h1>
                    <form method="GET" class="mb-4 flex justify-end">
                        <input 
                            type="text" 
                            name="search" 
                            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                            placeholder="Student Number..." 
                            class="py-2 px-4 rounded-l-lg border-0 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <button 
                            type="submit" 
                            class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-r-lg shadow transition"
                        >
                            Search
                        </button>
                    </form>
                </div>
                <div class="overflow-x-auto overflow-y-auto max-h-[600px] rounded-lg shadow">    
                    <table class="min-w-[900px] w-full bg-gray-800 text-white border border-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Student Number</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Name</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">2023-55555</td>
                                <td class="px-4 py-3 border-b border-gray-700">John Michael Bombales</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">Complete</span>
                                </td>
                                <td class="px-4 py-3 border-b border-gray-700 space-x-2">
                                    <button onclick="document.getElementById('evalModal').classList.remove('hidden');" type="button" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-semibold">View</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
        <!-- Main Content End Bitch -->
    </div>

        <div id="evalModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
    <div class="bg-gray-800 rounded-lg shadow-lg p-8 w-full max-w-5xl relative">
        <h2 class="text-xl font-bold text-yellow-500 mb-4">Subjects</h2>
            <div class="overflow-x-auto max-h-[600px] rounded-lg shadow" style="max-height:600px;">
                <table class="min-w-full bg-gray-800 text-white border border-gray-700">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Accountabilities</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-4 py-3 border-b border-gray-700">1x1 picture</td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pending</span>
                                <!-- if nag submit na-->
                                <!-- <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pass</span> -->
                            </td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <button type="submit" class="px-2 py-1 bg-yellow-500 text-gray-900 font-semibold rounded-lg hover:bg-yellow-600 transition">Approve</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-4 py-3 border-b border-gray-700">Form 137</td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pending</span>
                                <!-- if nag submit na-->
                                <!-- <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pass</span> -->
                            </td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <button type="submit" class="px-2 py-1 bg-yellow-500 text-gray-900 font-semibold rounded-lg hover:bg-yellow-600 transition">Approve</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-4 py-3 border-b border-gray-700">PSA</td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pending</span>
                                <!-- if nag submit na-->
                                <!-- <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pass</span> -->
                            </td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <button type="submit" class="px-2 py-1 bg-yellow-500 text-gray-900 font-semibold rounded-lg hover:bg-yellow-600 transition">Approve</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-4 py-3 border-b border-gray-700">Certificate of Good Moral</td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pending</span>
                                <!-- if nag submit na -->
                                <!-- <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pass</span> -->
                            </td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <button type="submit" class="px-2 py-1 bg-yellow-500 text-gray-900 font-semibold rounded-lg hover:bg-yellow-600 transition">Approve</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex justify-end gap-2 pt-4">
                    <!-- if kaya, yung accept btn,mag show lang pag walang pending -->
                    <button type="button" onclick="document.getElementById('evalModal').classList.add('hidden');" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-yellow-500 text-gray-900 font-bold rounded-lg hover:bg-yellow-600 transition">Save</button>
                </div>
            </div>
        <button type="button" onclick="document.getElementById('evalModal').classList.add('hidden');" class="absolute top-2 right-2 text-white text-xl">&times;</button>
    </div>
</div>
    
</div>
</body>
</html>