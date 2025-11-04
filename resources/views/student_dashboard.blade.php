<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center">

    <div class="flex justify-between items-center mb-8">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                🚪 Logout
            </button>
        </form>
    </div>


    <!-- Welcome Section -->
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-gray-800">
            <h1 class="text-4xl font-bold text-gray-800">
                👋 Welcome, 
                @if(isset($student) && $student)
                    {{ $student->student_firstName }} {{ $student->student_lastName }}
                @else
                    {{ auth()->user()->name }}
                @endif!
            </h1>
            
        </h1>
        <p class="text-lg text-gray-600 mt-2">
            Manage your profile, classes, and subjects below.
        </p>
    </div>

    <!-- Student Image -->
<div class="mb-6">
    <img src="https://cdn-icons-png.flaticon.com/512/201/201818.png" 
         alt="Student Illustration" 
         class="w-48 h-48 mx-auto rounded-full shadow-lg border-4 border-white">
</div>

 <!-- Tabs Container -->
 <div class="w-full max-w-5xl bg-white rounded-xl shadow-lg p-6">
        
    <!-- Tab Navigation -->
    <div class="flex border-b mb-6">
        <button data-tab="profile" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-blue-600 text-blue-600">
            👤 Profile
        </button>
        <button data-tab="classes" class="tab-btn flex-1 py-3 text-center font-semibold border-b-2 border-transparent text-gray-600">
            📚 Classes
        </button>
        
    </div>

     <!-- Tab Content -->
     <div id="tab-content">
            
        <!-- Profile Tab -->
        <div id="profile" class="tab-pane">
            @if($student)
                <h2 class="text-xl font-bold mb-4">Your Profile</h2>
                <p><strong>Name:</strong> {{ $student->student_firstName }} {{ $student->student_lastName  }}</p>
                <p><strong>Email:</strong> {{ $student->student_email }}</p>
                <p><strong>Phone:</strong> {{ $student->phone ?? 'Not Provided' }}</p>
                <div class="mt-4">
                    <a href="{{ route('student.profile') }}" 
                       class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                        ✏️ Edit Profile
                    </a>
                </div>
            @else
                <p class="text-gray-600">You have not filled your credentials yet.</p>
                <a href="{{ route('student-detail.create') }}" 
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 mt-4 inline-block">
                    ✍️ Fill Up Your Credentials
                </a>
            @endif
        </div>


     <!-- Classes Tab -->
<div id="classes" class="tab-pane hidden">
    <h2 class="text-xl font-bold mb-4">My Class</h2>

    @forelse($classes as $class)
        <div class="mb-4 p-4 border rounded-lg bg-gray-50 text-center">
            <strong class="text-blue-700 text-lg">
                {{ $class->schoolClass->name ?? 'Class not assigned yet' }}
            </strong>
        </div>
    @empty
        <p class="text-gray-600 text-center">No class assigned yet.</p>
    @endforelse
</div>
 

    <div class="bg-white shadow p-6 rounded-lg mb-6">
        <h2 class="text-xl font-semibold mb-2">Profile Status</h2>
    
        @if($student)
            @if($student->status == 'under_review')
                <p class="text-yellow-600 font-bold">⏳ Your profile is under review</p>
            @elseif($student->status == 'accepted')
                <p class="text-green-600 font-bold">✅ Your profile has been approved</p>
            @elseif($student->status == 'rejected')
                <div class="bg-red-100 text-red-600 p-3 rounded-md mb-4">
                    ❌ Your profile has been rejected.  
                    <strong>Reason:</strong> {{ $student->reasonOfRejection ?? 'Not specified' }}
                </div>
            @endif
        @else
            <p class="text-gray-500">No profile found. Please complete your registration form.</p>
        @endif
    </div>

    @if(session('warning'))
    <div class="bg-yellow-100 text-yellow-800 border border-yellow-300 px-4 py-3 rounded mt-4 max-w-5xl">
        ⚠️ {{ session('warning') }}
    </div>
@endif


    {{-- <!-- Action Button -->
    <div class="text-center">
        <a href="{{ route('student-detail.create') }}"
           class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition duration-300">
            ✍️ Fill Up Your Credentials
        </a>

        @if(auth()->user()->studentDetail) <a href="{{ route('student.profile') }}" class="bg-green-500 text-white p-6 rounded-xl shadow hover:bg-green-600"> 👤 View / Edit My Profile </a> @endif
    </div> --}}

      <!-- jQuery Script for Tabs -->
      <script>
        $(document).ready(function () {
            $(".tab-btn").click(function () {
                let tab = $(this).data("tab");

                // Hide all tab panes
                $(".tab-pane").addClass("hidden");

                // Show selected tab
                $("#" + tab).removeClass("hidden");

                // Reset all tab styles
                $(".tab-btn").removeClass("border-blue-600 text-blue-600")
                             .addClass("border-transparent text-gray-600");

                // Highlight active tab
                $(this).addClass("border-blue-600 text-blue-600")
                       .removeClass("border-transparent text-gray-600");
            });
        });
    </script>


</body>
</html>
