<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-4xl mx-auto my-10 bg-white shadow-lg rounded-lg p-6">

        <h1 class="text-2xl font-bold text-gray-700 mb-6">Student Details</h1>

        <!-- Student Profile Image -->
        <div class="mb-8 flex flex-col items-center">
            @if ($students->profile_image)
                <img src="{{ asset('storage/' . $students->profile_image) }}" 
                     alt="Student Image" 
                     class="w-32 h-32 rounded-full object-cover shadow-md border">
                <p class="mt-2 text-gray-600">Profile Image</p>
            @else
                <p class="text-gray-400 italic">No profile image uploaded</p>
            @endif
        </div>

        <!-- Personal Details Section -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-blue-600 border-b pb-2 mb-4">Personal Details</h2>
            <div class="grid grid-cols-2 gap-4">
                <div><strong>First Name:</strong> {{ $students->student_firstName }}</div>
                <div><strong>Last Name:</strong> {{ $students->student_lastName }}</div>
                <div><strong>Email:</strong> {{ $students->student_email ?? 'N/A' }}</div>
                <div><strong>Date of Birth:</strong> {{ $students->student_dob ?? 'N/A' }}</div>
                <div><strong>Gender:</strong> {{ $students->student_gender }}</div>
                <div><strong>Class:</strong> {{ $students->classDetail->schoolClass->name ?? 'Not Assigned' }}</div>
                <div><strong>Postal Address:</strong> {{ $students->student_postal_address }}</div>
                <div><strong>Postal Code:</strong> {{ $students->student_postal_code }}</div>
                <div><strong>Student District:</strong> {{ $students->student_district }}</div>
                <div><strong>Province:</strong> {{ $students->student_province }}</div>
            </div>
        </div>

        <!-- Parent / Guardian Details Section -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-green-600 border-b pb-2 mb-4">Parents / Guardians Details</h2>
            <div class="grid grid-cols-2 gap-4">
                <div><strong>Parent First Name:</strong> {{ $students->parent_first_name }}</div>
                <div><strong>Parent Last Name:</strong> {{ $students->parent_last_name }}</div>
                <div><strong>CNIC:</strong> {{ $students->cnic }}</div>
                <div><strong>Parent Alive:</strong> {{ $students->parents_alive }}</div>
                <div><strong>Relationship:</strong> {{ $students->relationship }}</div>
                <div><strong>Guardian First Name:</strong> {{ $students->guardian_first_name }}</div>
                <div><strong>Guardian Last Name:</strong> {{ $students->guardian_last_name }}</div>
                <div><strong>Guardian Relation:</strong> {{ $students->guardian_relation_detail }}</div>
                <div><strong>Guardian CNIC:</strong> {{ $students->guardian_cnic }}</div>
                <div><strong>Parent/ Guardian Contact:</strong> {{ $students->parent_contact }}</div>
                <div><strong>Parent/Guardian Email:</strong> {{ $students->parent_email }}</div>
            </div>
        </div>

        <!-- School Leaving Certificate Section -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-purple-600 border-b pb-2 mb-4">School Leaving Certificate</h2>
            @if ($students->certificate)
                @if (Str::endsWith($students->certificate, ['.jpg', '.jpeg', '.png']))
                    <!-- Show image -->
                    <img src="{{ asset('storage/' . $students->certificate) }}" 
                         alt="School Leaving Certificate" 
                         class="w-full max-w-lg rounded-lg shadow-md border">
                @elseif (Str::endsWith($students->certificate, '.pdf'))
                    <!-- Show PDF -->
                    <iframe src="{{ asset('storage/' . $students->certificate) }}" 
                            class="w-full h-96 border rounded-lg shadow-md"></iframe>
                @endif

                <!-- Download button -->
                <a href="{{ asset('storage/' . $students->certificate) }}" 
                   target="_blank"
                   class="mt-3 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    View / Download Certificate
                </a>
            @else
                <p class="text-gray-400 italic">No certificate uploaded</p>
            @endif
        </div>

        <!-- Back Button -->
        <div class="mt-6">
            <a href="{{ route('students.index') }}" 
               class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
               Back to List
            </a>
        </div>

    </div>

</body>
</html>
