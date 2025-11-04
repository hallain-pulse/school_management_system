{{-- resources/views/teacher/partials/students-list.blade.php --}}
@php /* $students is a collection passed from controller */ @endphp

<style>
  /* small custom tweaks (kept minimal because Tailwind is primary) */
  .attendance-option input[type="radio"] {
    /* increase clickable area without changing native look too much */
    width: 1.05rem;
    height: 1.05rem;
  }
  /* style numeric input arrows hidden for better look on some browsers */
  input[type=number]::-webkit-outer-spin-button,
  input[type=number]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
</style>

@if($students->isEmpty())
    <p class="text-gray-600 italic">No students found for this class.</p>
@else
    <div class="space-y-4">
        @foreach($students as $student)
            <div
                class="p-4 border rounded-lg bg-white shadow-sm hover:shadow-md transition-shadow duration-150 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <!-- left: student name -->
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-semibold">
                        {{ strtoupper(substr($student->student_firstName,0,1) . substr($student->student_lastName,0,1)) }}
                    </div>
                    <div>
                        <p class="text-gray-800 font-semibold text-lg">
                            {{ $student->student_firstName }} {{ $student->student_lastName }}
                        </p>
                        <p class="text-sm text-gray-500">ID: <span class="font-medium text-gray-700">{{ $student->id }}</span></p>
                    </div>
                </div>

                <!-- right: attendance controls -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                    <div class="flex items-center space-x-2 attendance-option">
                        <label class="inline-flex items-center cursor-pointer px-3 py-1 rounded-full border border-gray-200 bg-gray-50 hover:bg-gray-100">
                            <input type="radio" name="attendance[{{ $student->id }}]" value="present" class="mr-2" checked>
                            <span class="text-sm">Present</span>
                        </label>

                        <label class="inline-flex items-center cursor-pointer px-3 py-1 rounded-full border border-gray-200 bg-gray-50 hover:bg-gray-100">
                            <input type="radio" name="attendance[{{ $student->id }}]" value="absent" class="mr-2">
                            <span class="text-sm">Absent</span>
                        </label>

                        <label class="inline-flex items-center cursor-pointer px-3 py-1 rounded-full border border-gray-200 bg-gray-50 hover:bg-gray-100">
                            <input type="radio" name="attendance[{{ $student->id }}]" value="late" class="mr-2">
                            <span class="text-sm">Late</span>
                        </label>
                    </div>

                    <div class="flex items-center space-x-2">
                        <label class="text-sm text-gray-600">Fine (Rs)</label>
                        <input
                            type="number"
                            name="fine_amount[{{ $student->id }}]"
                            placeholder="0"
                            min="0"
                            class="w-24 px-2 py-1 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300"
                        >
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
