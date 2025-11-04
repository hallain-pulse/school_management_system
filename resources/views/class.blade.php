<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Class Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">

  <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-center text-blue-700">Class Form</h1>

    <div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Class Form</h2>
    
        <form action="{{ route('classes.store') }}" method="POST" class="space-y-4">
            @csrf
    
            <!-- Class Dropdown -->
            <div>
                <label for="school_class_id" class="block font-medium text-gray-700 mb-1">Class</label>
                <select name="school_class_id" id="school_class_id"
                    class="w-full border-gray-300 rounded-md p-2 border focus:ring focus:ring-blue-200" required>
                    <option value="">Select Class</option>
                    @foreach($schoolClasses as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
    
            <!-- Teacher Dropdown -->
            <div>
                <label for="teacher_id" class="block font-medium text-gray-700 mb-1">Class Teacher</label>
                <select name="teacher_id" id="teacher_id"
                    class="w-full border-gray-300 rounded-md p-2 border focus:ring focus:ring-blue-200">
                    <option value="">Select Teacher</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->first_name }} {{ $teacher->last_name }}</option>
                    @endforeach
                </select>
            </div>
    
            <!-- Class Strength -->
            <div>
                <label for="class_strength" class="block font-medium text-gray-700 mb-1">Class Strength</label>
                <input type="number" name="class_strength" id="class_strength" placeholder="e.g. 40"
                    class="w-full border-gray-300 rounded-md p-2 border focus:ring focus:ring-blue-200">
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
    </div>
    
    
  </div>

</body>
</html>
