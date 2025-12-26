<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Attendance Summary</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 py-10 px-6">

    <div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6">

        <h2 class="text-2xl font-bold mb-4">
            Attendance Summary – {{ $teacher->first_name }} {{ $teacher->last_name }}
        </h2>

        <p class="text-gray-600 mb-6">
            Month: <span class="font-semibold">{{ now()->format('F Y') }}</span>
        </p>

        @if ($attendances->isEmpty())
            <p class="text-center text-gray-500 py-10 text-lg">No attendance marked this month.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border-b text-left">Date</th>
                            <th class="px-4 py-2 border-b text-left">Status</th>
                            <th class="px-4 py-2 border-b text-left">Latitude</th>
                            <th class="px-4 py-2 border-b text-left">Longitude</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($attendances as $day)
                            @php
                                $date = \Carbon\Carbon::parse($day->attendance_date);
                            @endphp
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $date->format('d M Y') }}</td>

                                <td class="px-4 py-2 capitalize
                                    @if($day->status === 'present') text-green-600
                                    @elseif($day->status === 'absent') text-red-600
                                    @else text-yellow-600
                                    @endif">
                                    {{ $day->status }}
                                </td>

                                <td class="px-4 py-2">{{ $day->latitude ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $day->longitude ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('teachers.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                Back to Teachers List
            </a>
        </div>

    </div>

</body>
</html>
