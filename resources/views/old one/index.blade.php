<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buttons</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-start justify-center h-screen bg-gray-100">
    <div class="flex space-x-10">
        <!-- Student Button -->
        <div class="flex flex-col items-center">
            <img src="https://img.icons8.com/fluency/96/student-male.png" alt="Student Icon" class="w-20 h-20 mb-2">
            <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg shadow">
                Student
            </button>
        </div>

        <!-- Teacher Button -->
        <div class="flex flex-col items-start">
            <img src="https://img.icons8.com/fluency/96/teacher.png" alt="Teacher Icon" class="w-20 h-20 mb-2">
            <button class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg shadow">
                Teacher
            </button>
        </div>
    </div>
</body>
</html>