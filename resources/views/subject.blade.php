<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add School Subject</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center py-10">

    <form action="{{ route('subjects.store') }}"  method="POST" class="bg-white p-8 rounded-xl shadow-md w-full max-w-xl space-y-6">
        @csrf

        <h2 class="text-2xl font-bold text-gray-700 text-center mb-6">Add School Subject</h2>

        <!-- Subject Name -->
        <div>
            <label for="subject_name" class="block text-gray-600 mb-1">Subject Name</label>
            <input type="text" name="subject_name" id="subject_name" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        </div>

        <!-- Class -->
       <!-- Class -->
<div>
    <label for="class_id" class="block text-gray-600 mb-1">Class</label>
    <select name="class_id" id="class_id" class="w-full px-4 py-2 border rounded-md" required>
        <option value="">Select Class</option>
        @foreach($classes as $class)
            <option value="{{ $class->id }}">{{ $class->name }}</option>
        @endforeach
    </select>
</div>

       <!-- Teacher -->
<div>
    <label for="teacher_id" class="block text-gray-600 mb-1">Teacher Assigned</label>
    <select name="teacher_id" id="teacher_id" class="w-full px-4 py-2 border rounded-md" required>
        <option value="">Select Teacher</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}">{{ $teacher->first_name }} {{ $teacher->last_name }}</option>
        @endforeach
    </select>
</div>

        <!-- Department -->
        <div>
            <label for="department_id" class="block text-gray-600 mb-1">Department</label>
            <select name="department_id" id="department_id" class="w-full px-4 py-2 border rounded-md" required>
                <option value="">Select Department </option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}">{{ $department->department }}</option>
                @endforeach
            </select>
        </div>
        

        <!-- Subject Category -->
        <div>
            <label for="category" class="block text-gray-600 mb-1">Subject Category</label>
            <select name="category" id="category" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Select Category</option>
                <option value="Core">Core</option>
                <option value="Elective">Elective</option>
                <option value="Optional">Optional</option>
            </select>
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition">
                Save Subject
            </button>
            <a href="/sss" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 shadow inline-block rounded-lg">
                Cancel
            </a>
        </div>
    </form>

</body>
</html>
