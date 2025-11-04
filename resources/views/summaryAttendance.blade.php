<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Summary - {{ $class->schoolClass->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="max-w-5xl w-full bg-white shadow-lg rounded-xl p-8">
        <h1 class="text-3xl font-bold text-center text-blue-700 mb-8">
            Attendance Summary - {{ $class->schoolClass->name }}
        </h1>

        <table class="w-full border border-gray-300 rounded-lg overflow-hidden shadow">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3 text-left">Student</th>
                    <th class="p-3 text-center">Absent Days</th>
                    <th class="p-3 text-center">Late Days</th>
                    <th class="p-3 text-center">Total Fine (Rs)</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($summary as $record)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-3">{{ $record['student']->student_firstName }} {{ $record['student']->student_lastName }}</td>
                        <td class="p-3 text-center text-red-600 font-semibold">{{ $record['total_absent'] }}</td>
                        <td class="p-3 text-center text-yellow-600 font-semibold">{{ $record['total_late'] }}</td>
                        <td class="p-3 text-center text-blue-600 font-bold">{{ $record['fine'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            No attendance records for this month.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-8 flex justify-center">
            <a href="{{ url()->previous() }}" 
               class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition">
               ← Back
            </a>
        </div>
    </div>

</body>
</html>
