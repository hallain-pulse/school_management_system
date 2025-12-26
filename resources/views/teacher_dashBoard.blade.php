<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Teacher Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Fade in animation for overlay */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-fadeIn { animation: fadeIn 0.3s ease-out forwards; }

        /* Scale in animation for popup */
        @keyframes scaleIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .animate-scaleIn { animation: scaleIn 0.3s ease-out forwards; }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">

    

    <!-- Conditional overlay for rejected/blocked teacher -->
    @if(isset($teacherStatus) && $teacherStatus != 'accepted')
        <!-- TOP BANNER FOR REJECTED OR UNDER REVIEW -->
        <div class="fixed top-0 left-0 w-full bg-yellow-100 text-yellow-800 p-4 text-center z-50 font-semibold shadow-md">
            @if($teacherStatus == 'rejected')
                ❌ Your profile has been rejected. You cannot access dashboard features.
            @else
                ⏳ Your profile is under review. Dashboard features are temporarily disabled.
            @endif
        </div>

        {{-- Push content down so banner doesn't overlap --}}
        <div class="h-16"></div>
    @endif  <!-- <-- THIS CLOSES $teacherStatus CHECK -->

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
        <!-- Top Bar -->
        <div class="w-full max-w-5xl flex justify-end mb-6 px-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                    🚪 Logout
                </button>
                <a href="{{ route('teacher.cv.download.own') }}" 
                   class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 inline-flex items-center gap-2">
                    📄 Download CV
                </a>
            </form>
        </div>

        <!-- Welcome -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-800">
                👋 Welcome, {{ $teacher->first_name ?? auth()->user()->name }}!
            </h1>
            <p class="text-lg text-gray-600 mt-2">
                Manage your profile, classes, subjects, and attendance below.
            </p>
        </div>

        <!-- Teacher Illustration -->
        <div class="mb-6">
            <img src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png"
                 alt="Teacher Illustration"
                 class="w-40 h-40 mx-auto rounded-full shadow-lg border-4 border-white">
        </div>

        <!-- Tabs Container -->
        <div class="w-full max-w-5xl bg-white rounded-xl shadow-lg p-6">

            <!-- Tab Navigation -->
            <div class="flex border-b mb-6">
                <button data-tab="profile" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-blue-600 text-blue-600">👤 Profile</button>
                <button data-tab="classes" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-transparent text-gray-600">📚 Classes</button>
                <button data-tab="subjects" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-transparent text-gray-600">📖 Subjects</button>
                <button data-tab="attendance" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-transparent text-gray-600">✅ Student Attendance</button>
                <button data-tab="teacherAttendance" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-transparent text-gray-600">🧑‍🏫 My Attendance</button>
            </div>

           <!-- Tab Content -->
    <div id="tab-content">

        <!-- Profile -->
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

                <div class="mt-4">
                    <a href="{{ route('teacher.cv.download.own') }}" 
                       class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                        📄 Download My CV
                    </a>
                </div>
                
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

        <!-- Classes -->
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
                <p class="text-gray-600 italic">You need to fill in your credentials before classes can be assigned.</p>
            @endif
        </div>

        <!-- Subjects -->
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
                <p class="text-gray-600 italic">You need to fill your credentials before subjects appear here.</p>
            @endif
        </div>

        <!-- Student Attendance -->
        <div id="attendance" class="tab-pane hidden">
            <h2 class="text-2xl font-bold mb-4 text-blue-700">Mark Attendance</h2>
            <form id="attendanceForm" action="{{ route('attendance.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="class_id" class="block text-sm font-medium text-gray-700">Select Class</label>
                    <select name="class_id" id="class_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        <option value="">-- Choose Class --</option>
                        @foreach($teacher->classes as $detail)
                            <option value="{{ $detail->schoolClass->id }}">
                                {{ $detail->schoolClass->name ?? 'Unnamed Class' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="students-list" class="space-y-4">
                    <p class="text-gray-500 italic">Please select a class to mark students attendance</p>
                </div>

                <div class="mt-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Submit Attendance
                    </button>
                </div>
            </form>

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
        </div>

        <!-- Teacher Attendance -->
        <div id="teacherAttendance" class="tab-pane hidden">
            <div class="p-6 bg-white rounded-lg shadow mb-6">
                <h3 class="text-xl font-bold mb-4 text-blue-700">Mark Your Attendance</h3>

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
                @endif

                <form id="teacherAttendanceForm" action="{{ route('teacher.attendance.mark') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">

                    <div>
                        <label class="font-semibold mb-2 block">Select Status:</label>
                        <div class="flex space-x-6">
                            <label class="flex items-center space-x-2">
                                <input type="radio" name="status" value="present" required class="form-radio text-green-600">
                                <span>Present</span>
                            </label>

                            <label class="flex items-center space-x-2">
                                <input type="radio" name="status" value="absent" class="form-radio text-red-600">
                                <span>Absent</span>
                            </label>

                            <label class="flex items-center space-x-2">
                                <input type="radio" name="status" value="leave" class="form-radio text-yellow-500">
                                <span>Leave</span>
                            </label>
                        </div>
                    </div>

                    <button type="button"
        id="getLocationBtn"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 mb-3">
    📍 Get My Location
</button>

<p id="locationStatus" class="text-sm text-gray-600 mb-3">
    Location not captured yet.
</p>


                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Submit Attendance
                    </button>
                </form>
            </div>

            <div class="p-6 bg-white rounded-lg shadow">
                <h3 class="text-xl font-bold mb-4 text-gray-700">Your Attendance History</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">Date</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attendances as $attendance)
                                <tr class="text-gray-700">
                                    <td class="px-4 py-2 border">{{ $attendance->attendance_date }}</td>
                                    <td class="px-4 py-2 border">
                                        @if($attendance->status == 'present')
                                            <span class="bg-green-200 text-green-800 px-2 py-1 rounded">Present</span>
                                        @elseif($attendance->status == 'absent')
                                            <span class="bg-red-200 text-red-800 px-2 py-1 rounded">Absent</span>
                                        @else
                                            <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded">Leave</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border">
                                        Lat: {{ $attendance->latitude }} <br>
                                        Long: {{ $attendance->longitude }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
        </div>
    @endif

    @if(session('warning'))
        <div class="bg-yellow-100 text-yellow-800 border border-yellow-300 px-4 py-3 rounded mt-4 max-w-5xl">
            ⚠️ {{ session('warning') }}
        </div>
    @endif

<!-- Scripts -->
<script>
    $(function () {
        // -----------------------------
        // CSRF Setup for AJAX (jQuery)
        // -----------------------------
        $.ajaxSetup({
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content') }
        });
    
        // -----------------------------
        // Initialize: show profile tab by default
        // -----------------------------
        function activateTab(name) {
            $(".tab-pane").addClass("hidden");
            $("#" + name).removeClass("hidden");
    
            $(".tab-btn")
                .removeClass("border-blue-600 text-blue-600")
                .addClass("border-transparent text-gray-600");
    
            $('.tab-btn[data-tab="' + name + '"]')
                .addClass("border-blue-600 text-blue-600")
                .removeClass("border-transparent text-gray-600");
        }
    
        // Activate profile tab on load (safe even if already active)
        activateTab('profile');
    
        // -----------------------------
        // TAB SWITCHING (preventDefault to stop accidental submits)
        // -----------------------------
        $(document).on("click", ".tab-btn", function (e) {
            e.preventDefault();
            const tab = $(this).data("tab");
            if (!tab) return;
            activateTab(tab);
            // optional: scroll to top of tab content
            // document.getElementById('tab-content').scrollIntoView({behavior: 'smooth'});
        });
    
        // -----------------------------
        // LOAD STUDENTS ON CLASS SELECT
        // -----------------------------
        $(document).on("change", "#class_id", function () {
            const classId = $(this).val();
    
            if (!classId) {
                $("#students-list").html("<p>Please select a class.</p>");
                return;
            }
    
            $("#students-list").html('<p class="text-blue-600">Loading students…</p>');
    
            $.get("/teacher/classes/" + classId + "/students")
                .done(function (html) {
                    $("#students-list").html(html);
                    loadAttendanceSummary(); // refresh summary after students load
                })
                .fail(function (xhr) {
                    console.error("Students load failed:", xhr.responseText);
                    $("#students-list").html('<p class="text-red-600">Failed to load students.</p>');
                });
        });
    
        // -----------------------------
        // LOAD ATTENDANCE SUMMARY (for selected class)
        // -----------------------------
        function loadAttendanceSummary() {
            const classId = $("#class_id").val();
            if (!classId) return;
    
            $.get("/attendance/summary/" + classId)
                .done(function (html) {
                    $("#summary-content").html(html);
                })
                .fail(function (xhr) {
                    console.error("Summary load failed:", xhr.responseText);
                });
        }
    
        // -----------------------------
        // STUDENT ATTENDANCE FORM (AJAX)
        // -----------------------------
        $(document).on("submit", "#attendanceForm", function (e) {
            e.preventDefault();
            const $form = $(this);
            const btn = $form.find("button[type='submit']");
            btn.prop("disabled", true).addClass("opacity-50 cursor-not-allowed");
    
            $.post("/attendance/mark", $form.serialize())
                .done(function () {
                    alert("✅ Attendance saved!");
                    loadAttendanceSummary();
                })
                .fail(function (xhr) {
                    console.error("Save failed:", xhr.responseText);
                    alert("❌ Error saving attendance.");
                })
                .always(function () {
                    btn.prop("disabled", false).removeClass("opacity-50 cursor-not-allowed");
                });
        });
    
        // -----------------------------
        // TEACHER ATTENDANCE: UI state
        // - Submit disabled until location captured
        // -----------------------------
        const teacherSubmitBtn = $("#teacherAttendanceForm").find("button[type='submit']");
        teacherSubmitBtn.prop("disabled", true).addClass("opacity-50 cursor-not-allowed");
    
        // -----------------------------
        // GET LOCATION BUTTON (one-shot capture)
        // -----------------------------
        $(document).on("click", "#getLocationBtn", function (e) {
            e.preventDefault();
            const $status = $("#locationStatus");
            $status.text("📡 Getting your location…");
    
            if (!navigator.geolocation) {
                $status.text("❌ Geolocation not supported by your browser.");
                return;
            }
    
            // Use a slightly larger timeout and reasonable maximumAge
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    const lat = pos.coords.latitude;
                    const lon = pos.coords.longitude;
    
                    $("#latitude").val(lat);
                    $("#longitude").val(lon);
    
                    $status.html(
                        "✅ Location captured:<br>" +
                        "Lat: <strong>" + lat + "</strong>, " +
                        "Long: <strong>" + lon + "</strong>"
                    );
    
                    // enable submit for teacher attendance
                    teacherSubmitBtn.prop("disabled", false).removeClass("opacity-50 cursor-not-allowed");
                },
                function (err) {
                    // More helpful error messages
                    switch (err.code) {
                        case err.PERMISSION_DENIED:
                            $status.text("❌ Permission denied. Please allow location access in your browser.");
                            break;
                        case err.POSITION_UNAVAILABLE:
                            $status.text("❌ Position unavailable. Try again or check device location settings.");
                            break;
                        case err.TIMEOUT:
                            $status.text("❌ Location request timed out. Try again.");
                            break;
                        default:
                            $status.text("❌ Could not get location. (Error code: " + err.code + ")");
                    }
                    console.error("Geolocation error:", err);
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        });
    
        // -----------------------------
        // TEACHER ATTENDANCE SUBMIT (AJAX)
        // -----------------------------
        $(document).on("submit", "#teacherAttendanceForm", function (e) {
            e.preventDefault();
    
            // guard: ensure location exists (simple check)
            const lat = $("#latitude").val();
            const lon = $("#longitude").val();
            if (!lat || !lon) {
                alert("❗ Please capture your location first by clicking 'Get My Location'.");
                return;
            }
    
            const $form = $(this);
            const $btn = $form.find("button[type='submit']");
            $btn.prop("disabled", true).addClass("opacity-50 cursor-not-allowed");
    
            $.post("{{ route('teacher.attendance.mark') }}", $form.serialize())
                .done(function () {
                    alert("✅ Attendance marked!");
                    // reload to reflect new history row (or you could refresh via AJAX)
                    location.reload();
                })
                .fail(function (xhr) {
                    console.error("Teacher attendance save failed:", xhr.responseText);
                    alert("❌ Unable to save attendance. See console for details.");
                    $btn.prop("disabled", false).removeClass("opacity-50 cursor-not-allowed");
                });
        });
    
        // -----------------------------
        // Helpful: If the page was loaded with a preselected class, trigger load
        // -----------------------------
        if ($("#class_id").length && $("#class_id").val()) {
            $("#class_id").trigger("change");
        }
    });


  

    // $(function() {
    // const teacherStatus = "{{ $teacherStatus ?? 'accepted' }}";

    // // BLOCK ALL TABS if profile not accepted
    // if (teacherStatus != 'accepted') {
    //     $(".tab-btn").addClass("cursor-not-allowed opacity-50");
    //     $(".tab-btn").on("click", function(e) {
    //         e.preventDefault();
    //         alert("⚠️ Dashboard features are disabled because your profile is not approved.");
    //     });

    //     // Also hide tab content completely
    //     $(".tab-pane").addClass("hidden");

    //     // Optionally, hide dashboard cards or main content
    //     $("#dashboard, #tab-content").hide();
    // }

    $(function () {
    const teacherStatus = @json(strtolower(trim($teacherStatus ?? 'accepted')));

    // ONLY block if status exists AND is not accepted
    if (teacherStatus && teacherStatus !== 'accepted') {

        $(".tab-btn")
            .addClass("cursor-not-allowed opacity-50")
            .removeClass("text-blue-600");

        $(".tab-btn").on("click", function (e) {
            e.preventDefault();
            alert("⚠️ Your profile is not approved yet.");
        });

        $(".tab-pane").addClass("hidden");
    }
});



    </script>
    
    

</body>
</html>
