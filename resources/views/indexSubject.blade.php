<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>No Data Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10 px-4" x-data="{ showTable: false }">

    <!-- Header -->
    <div class="w-full flex justify-between items-center px-6 mb-10">
        <a href="/sss" class="block">
        <button class="bg-white border border-gray-300 rounded-full px-4 py-2 shadow-sm hover:bg-gray-200">
            Dashboard
        </button>
        </a>
        <div class="flex space-x-4">
            å
            <a href="/sub" class="block">
            <button 
                @click="showTable = true"
                class="bg-white border border-blue-500 text-blue-600 rounded-full px-4 py-2 shadow-sm hover:bg-blue-100"
            >
                Add Subjects
            </button>
            </a>
            <input type="text" placeholder="Search..." class="border border-gray-300 rounded-full px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>
    </div>

    <!-- SECTION: No Data View (before button click) -->
    <template x-if="!showTable">
        <div class="flex flex-col items-center justify-center">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">No Data View</h2>

            <div class="w-60 h-60 bg-white border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400 mb-4 p-4">
                <!-- Heroicons Illustration -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M20 13V5a2 2 0 00-2-2H6a2 2 0 00-2 2v8m16 0a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4a2 2 0 012-2m16 0h-4a3 3 0 01-6 0H4" />
                </svg>
            </div>

            <p class="text-center text-gray-600 text-lg mb-6">No Data is Held</p>

            <button 
                @click="showTable = true"
                class="bg-blue-600 text-white px-6 py-2 rounded-full shadow hover:bg-blue-700"
            >
                Add Student
            </button>
        </div>
    </template>

    <!-- SECTION: Student Table (after button click) -->
    <template x-if="showTable">
        <div class="max-w-4xl mx-auto">
            <h3 class="text-2xl font-bold text-gray-700 mb-4">Student Data</h3>
            <div class="overflow-x-auto bg-white rounded-xl shadow">
                <table class="min-w-full text-left border border-gray-200">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-6 py-3 border-b">Name</th>
                            <th class="px-6 py-3 border-b">Class</th>
                            <th class="px-6 py-3 border-b">Teacher</th>
                            <th class="px-6 py-3 border-b">Subject</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 border-b">Ali Khan</td>
                            <td class="px-6 py-4 border-b">10</td>
                            <td class="px-6 py-4 border-b">Mr. Ahmed</td>
                            <td class="px-6 py-4 border-b">Math</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 border-b">Sara Iqbal</td>
                            <td class="px-6 py-4 border-b">9</td>
                            <td class="px-6 py-4 border-b">Ms. Fatima</td>
                            <td class="px-6 py-4 border-b">Science</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </template>

</body>
</html>
