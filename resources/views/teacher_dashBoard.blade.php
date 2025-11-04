<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">

    {{-- added on 23 Oct --}}
    @if(isset($showProfilePrompt) && $showProfilePrompt)
    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6">
        <p class="font-semibold">Welcome!</p>
        <p>You need to complete your teacher profile before accessing dashboard features.</p>
        <a href="{{ route('teacher.create') }}" 
           class="mt-2 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
           Fill Your Profile
        </a>
    </div>
@else
    {{-- your normal dashboard content (tabs: classes, attendance, etc.) --}}

    <!-- 🔹 Top Bar with Logout -->
    <div class="w-full max-w-5xl flex justify-end mb-6 px-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                🚪 Logout
            </button>
        </form>
    </div>

    <!-- 🔹 Welcome Section -->
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-gray-800">
            👋 Welcome, {{ $teacher->first_name ?? auth()->user()->name }}!
        </h1>
        <p class="text-lg text-gray-600 mt-2">
            Manage your profile, classes, subjects, and attendance below.
        </p>
    </div>

    <!-- 🔹 Teacher Illustration -->
    <div class="mb-6">
        <img src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png"
             alt="Teacher Illustration"
             class="w-40 h-40 mx-auto rounded-full shadow-lg border-4 border-white">
    </div>

    <!-- 🔹 Tabs Container -->
    <div class="w-full max-w-5xl bg-white rounded-xl shadow-lg p-6">

        <!-- Tab Navigation -->
        <div class="flex border-b mb-6">
            <button data-tab="profile" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-blue-600 text-blue-600">👤 Profile</button>
            <button data-tab="classes" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-transparent text-gray-600">📚 Classes</button>
            <button data-tab="subjects" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-transparent text-gray-600">📖 Subjects</button>
            <button data-tab="attendance" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-transparent text-gray-600">✅ Attendance</button>
        </div>

        <!-- Tab Content -->
        <div id="tab-content">

            <!-- 🔸 Profile Tab -->
            <div id="profile" class="tab-pane">
                @if($teacher)
                    <h2 class="text-xl font-bold mb-4">Your Profile</h2>
                    <p><strong>Name:</strong> {{ $teacher->first_name }} {{ $teacher->last_name }}</p>
                    <p><strong>Email:</strong> {{ $teacher->email }}</p>
                    <p><strong>Phone:</strong> {{ $teacher->phone ?? 'Not Provided' }}</p>

                    <div class="mt-4">
                        <a href="{{ route('teacher.profile') }}" 
                           class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                            ✏️ Edit Profile
                        </a>
                    </div>

                    <!-- Profile Status -->
                    <div class="mt-6 bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">Profile Status:</h3>
                        @if($teacher->status == 'under_review')
                            <p class="text-yellow-600 font-bold">⏳ Under Review</p>
                        @elseif($teacher->status == 'accepted')
                            <p class="text-green-600 font-bold">✅ Approved</p>
                        @elseif($teacher->status == 'rejected')
                            <div class="bg-red-100 text-red-600 p-3 rounded-md mb-4">
                                ❌ Rejected — <strong>Reason:</strong> {{ $teacher->reasonOfRejection ?? 'Not specified' }}
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-gray-600">You have not filled your credentials yet.</p>
                    <a href="{{ route('teacher-detail.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 mt-4 inline-block">
                        ✍️ Fill Up Your Credentials
                    </a>
                @endif
            </div>

            {{-- <!-- 🔸 Classes Tab --> (23 0ct , bugwas there that error was coming that after login new teacher, error was giving)
            <div id="classes" class="tab-pane hidden">
                <h2 class="text-xl font-bold mb-4">My Assigned Classes</h2>
                @forelse($teacher->classes as $detail)
                    <div class="mb-4 p-4 border rounded-lg bg-gray-50">
                        <p><strong>Class:</strong> {{ $detail->schoolClass?->name ?? 'Unknown' }}</p>
                        <p><strong>Strength:</strong> {{ $detail->class_strength ?? 'N/A' }}</p>
                    </div>
                @empty
                    <p>No classes assigned yet.</p>
                @endforelse
            </div> --}}
            <!-- 🔸 Classes Tab -->
        <div id="classes" class="tab-pane hidden">
            <h2 class="text-xl font-bold mb-4">My Assigned Classes</h2>

            @if($teacher)
                @forelse($teacher->classes as $detail)
                    <div class="mb-4 p-4 border rounded-lg bg-gray-50">
                        <p><strong>Class:</strong> {{ $detail->schoolClass?->name ?? 'Unknown' }}</p>
                        <p><strong>Strength:</strong> {{ $detail->class_strength ?? 'N/A' }}</p>
                    </div>
                @empty
                    <p>No classes assigned yet.</p>
                @endforelse
            @else
                <p class="text-gray-600 italic">
                    You need to fill in your credentials before classes can be assigned.
                </p>
            @endif
        </div>


            {{-- <!-- 🔸 Subjects Tab --> (23 oct,, same like for classes above)
            <div id="subjects" class="tab-pane hidden">
                <h2 class="text-xl font-bold mb-4">My Subjects</h2>
                @forelse($subjects as $subject)
                    <div class="p-3 border rounded-md mb-3 bg-gray-50">
                        <strong>{{ $subject->subject_name }}</strong>
                        <p>Class: {{ $subject->classDetail->name ?? 'N/A' }}</p>
                    </div>
                @empty
                    <p>No subjects assigned yet.</p>
                @endforelse
            </div> --}}
            <!-- 🔸 Subjects Tab -->
            <div id="subjects" class="tab-pane hidden">
                <h2 class="text-xl font-bold mb-4">My Subjects</h2>

                @if($teacher)
                    @forelse($subjects as $subject)
                        <div class="p-3 border rounded-md mb-3 bg-gray-50">
                            <strong>{{ $subject->subject_name }}</strong>
                            <p>Class: {{ $subject->classDetail->name ?? 'N/A' }}</p>
                        </div>
                    @empty
                        <p>No subjects assigned yet.</p>
                    @endforelse
                @else
                    <p class="text-gray-600 italic">
                        You need to fill your credentials before subjects appear here.
                    </p>
                @endif
            </div>


            <!-- 🔸 Attendance Tab -->
            <div id="attendance" class="tab-pane hidden">
                <h2 class="text-2xl font-bold mb-4 text-blue-700">Mark Attendance</h2>

                <!-- Class Dropdown -->
                <form action="{{ route('attendance.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="class_id" class="block text-sm font-medium text-gray-700">Select Class</label>
                        {{-- <select name="class_id" id="class_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Choose Class --</option>
                            @foreach($teacher->classes as $detail)
                                <option value="{{ $detail->schoolClass->id }}">
                                    {{ $detail->schoolClass->name }}
                                </option>
                            @endforeach
                        </select> (21 oct learn changes--}} 
                        <select name="class_id" id="class_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Choose Class --</option>
                            @foreach($teacher->classes as $detail)
                                <!-- 🟩 FIX: use the teacher’s class_detailing ID instead of schoolClass ID -->
                                <option value="{{ $detail->id }}">
                                    {{ $detail->schoolClass->name ?? 'Unnamed Class' }}
                                </option>
                            @endforeach
                        </select>
                        
                    </div>

                    <!-- Student List -->
                    {{-- <div id="students-list" class="space-y-4">
                        @forelse($students as $student)
                            <div class="p-4 border rounded-md bg-gray-50">
                                <p class="font-semibold">{{ $student->student_firstName }} {{ $student->student_lastName }}</p>
                                <div class="mt-2 flex space-x-4">
                                    <label><input type="radio" name="attendance[{{ $student->id }}]" value="present" checked> Present</label>
                                    <label><input type="radio" name="attendance[{{ $student->id }}]" value="absent"> Absent</label>
                                    <label><input type="radio" name="attendance[{{ $student->id }}]" value="late"> Late</label>
                                </div>
                                <input type="number" name="fine_amount[{{ $student->id }}]" placeholder="Fine (if any)" class="mt-2 border-gray-300 rounded-md shadow-sm">
                            </div>
                        @empty
                            <p class="text-gray-600">No students found for your assigned classes.</p>
                        @endforelse
                    </div> (21 Oct--}}

                    <!-- STUDENT LIST: will be filled by AJAX when a class is selected -->
        <div id="students-list" class="space-y-4">
            <p class="text-gray-500 italic">Please select a class to mark students attendance</p>
        </div>

        <!-- AJAX to load students partial -->
        <script>
            $(document).ready(function () {
                $('#class_id').on('change', function () {
                const classDetailId = $(this).val();

                if (!classDetailId) {
                    $('#students-list').html('<p class="text-gray-500 italic">Please select a class to load students.</p>');
                         return;
                     }

             $('#students-list').html('<p class="text-blue-600">Loading students…</p>');

                $.ajax({
                     url: '/teacher/classes/' + classDetailId + '/students',
                     type: 'GET',
                        success: function (html) {
                         // server returns rendered HTML partial
                        $('#students-list').html(html);
                    },
                        error: function () {
                        $('#students-list').html('<p class="text-red-600">Failed to load students. Try again.</p>');
                     }
                 });
                });
                });
         </script>


                    <div class="mt-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                            Submit Attendance
                        </button>
                    </div>
                </form>

                {{-- <!-- Attendance Summary -->
                <div class="mt-10">
                    <h3 class="text-xl font-semibold mb-3 text-gray-800">📊 Monthly Attendance Summary</h3>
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
                                    $fine = $records->sum('fine');
                                @endphp
                                <tr>
                                    <td class="p-2 border">{{ $student->student_firstName }} {{ $student->student_lastName }}</td>
                                    <td class="p-2 border text-center">{{ $absentDays }}</td>
                                    <td class="p-2 border text-center">{{ $fine }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div> (22 Oct)--}}
            <!-- Attendance Summary -->
            <div id="attendance-summary" class="mt-10">
                <h3 class="text-xl font-semibold mb-3 text-gray-800">📊 Monthly Attendance Summary</h3>
                <div id="summary-content">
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
                </div>
            </div>


        </div> <!-- End Tab Content -->
    </div>

    <!-- ⚠️ Warning Message -->
    @if(session('warning'))
        <div class="bg-yellow-100 text-yellow-800 border border-yellow-300 px-4 py-3 rounded mt-4 max-w-5xl">
            ⚠️ {{ session('warning') }}
        </div>
    @endif

    <!-- jQuery Script for Tabs -->
    <script>
        $(document).ready(function () {
            $(".tab-btn").click(function () {
                let tab = $(this).data("tab");
                $(".tab-pane").addClass("hidden");
                $("#" + tab).removeClass("hidden");
                $(".tab-btn").removeClass("border-blue-600 text-blue-600")
                             .addClass("border-transparent text-gray-600");
                $(this).addClass("border-blue-600 text-blue-600")
                       .removeClass("border-transparent text-gray-600");
            });
        });

                    function loadAttendanceSummary() {
                let classId = $('#class_id').val();
                if (!classId) return; // no class selected

                $.ajax({
                    url: "/attendance/summary/" + classId,
                    type: "GET",
                    success: function (html) {
                        $("#summary-content").html(html);
                    },
                    error: function (xhr) {
                        console.error("Error loading summary:", xhr.responseText);
                    }
                });
            }

            // ✅ Run after class selection
            $(document).on('change', '#class_id', function() {
                loadAttendanceSummary();
            });

            // ✅ Run automatically after attendance submission (if you use AJAX form)
            $(document).on('submit', '#attendanceForm', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();

                $.post('/attendance/store', formData, function(response) {
                    alert('Attendance saved!');
                    loadAttendanceSummary(); // Refresh summary
                }).fail(function(xhr) {
                    alert('Error saving attendance.');
                    console.error(xhr.responseText);
                });
            });
    </script>
@endif
</body>
</html>
