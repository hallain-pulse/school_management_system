<table class="w-full border border-gray-300 mt-3">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2 border">Student</th>
            <th class="p-2 border text-center">Absent Days</th>
            <th class="p-2 border text-center">Total Fine (Rs)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
            @php
                $records = $attendanceSummary->get($student->id, collect());
                $absentDays = $records->where('status', 'absent')->count();
                $fine = $records->sum('fine_amount');
            @endphp
            <tr>
                <td class="p-2 border">{{ $student->student_firstName }} {{ $student->student_lastName }}</td>
                <td class="p-2 border text-center">{{ $absentDays }}</td>
                <td class="p-2 border text-center">{{ $fine }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
