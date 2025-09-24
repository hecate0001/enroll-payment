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
                <div class="flex flex-col justify-center items-center h-[75vh]">
                    <div class="relative flex flex-col items-center rounded-[20px] w-[400px] mx-auto p-4 bg-gray-800 bg-clip-border shadow-3xl shadow-shadow-500">
                        <div class="relative flex h-32 w-full justify-center rounded-xl bg-cover" >
                            <img src='https://horizon-tailwind-react-git-tailwind-components-horizon-ui.vercel.app/static/media/banner.ef572d78f29b0fee0a09.png' class="absolute flex h-32 w-full justify-center rounded-xl bg-cover"> 
                            <div class="absolute -bottom-12 flex h-[87px] w-[87px] items-center justify-center rounded-full border-[4px] border-white bg-pink-400">
                                <img class="h-full w-full rounded-full" src='img/bg-main.png' alt="" />
                            </div>
                        </div> 
                        <div class="mt-16 flex flex-col items-center">
                            <h4 class="text-xl font-bold text-navy-700 text-yellow-300">
                            John Michael Bombales
                            </h4>
                            <p class="text-base font-normal text-white">2023-55555</p>
                        </div> 
                        <div class="mt-6 mb-3 flex gap-14 md:!gap-14">
                            <div class="flex flex-col items-center justify-center">
                            <p class="text-2xl font-bold text-navy-700 text-yellow-300">BSIT</p>
                            <p class="text-sm font-normal text-white">Course</p>
                            </div>
                            <div class="flex flex-col items-center justify-center">
                            <p class="text-2xl font-bold text-navy-700 text-yellow-300">
                                31M1
                            </p>
                            <p class="text-sm font-normal text-white">Section</p>
                            </div>
                            <div class="flex flex-col items-center justify-center">
                            <p class="text-2xl font-bold text-navy-700 text-yellow-300">
                                6
                            </p>
                            <p class="text-sm font-normal text-white">Enrolled <br> Subjects</p>
                            </div>
                        </div>
                        <div class="mt-6 mb-3 flex gap-14 md:!gap-14">
                            <div class="flex flex-col items-center justify-center">
                            <p class="text-xl font-bold text-navy-700 text-yellow-300">Student</p>
                            <p class="text-sm font-normal text-white">Type</p>
                            </div>
                            <div class="flex flex-col items-center justify-center">
                            <p class="text-lg font-bold text-navy-700 text-yellow-300">
                                09123456789
                            </p>
                            <p class="text-sm font-normal text-white">Phone</p>
                            </div>
                            <div class="flex flex-col items-center justify-center">
                            <p class="text-xl font-bold text-navy-700 text-yellow-300">
                                Male
                            </p>
                            <p class="text-sm font-normal text-white">Gender</p>
                            </div>
                        </div>
                    </div>  
                </div>
            </main>

            <aside class="w-80 bg-gray-800 text-white p-6 border-l border-gray-700">
                <div class="flex flex-col items-center text-center">
                    <img src="img/bg-main.png" alt="Profile" class="w-24 h-24 rounded-full mb-4 border-4 border-gray-600" />
                    <h2 class="text-xl font-semibold">John Michael Bombales</h2>
                    <p class="text-gray-400 mb-4">BSIT-31M1</p>
                    <div class="space-y-2 w-full">
                        <button class="w-full bg-yellow-500 hover:bg-yellow-600 text-gray-900 py-2 rounded font-semibold">View Profile</button>
                        <button onclick="" class="w-full bg-gray-700 hover:bg-gray-600 text-white py-2 rounded font-semibold">Logout</button>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</body>
</html>