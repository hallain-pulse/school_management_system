<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Students List</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10 px-4">

  <!-- Header -->
  <div class="w-full flex justify-between items-center px-6 mb-10">
    <a href="/sss" class="block">
      <button class="bg-white border border-gray-300 rounded-full px-4 py-2 shadow-sm hover:bg-gray-200">
        Dashboard
      </button>
    </a>
    <div class="flex space-x-4">
      <!-- ✅ Add Student button always visible -->
      {{-- <a href="{{ route('students.create') }}" class="block">
        <button id="add-student-btn-link" class="bg-white border border-blue-500 text-blue-600 rounded-full px-4 py-2 shadow-sm hover:bg-blue-100">
          Add Student
        </button>
      </a> --}}
      <select id="status-filter" onchange="location = this.value;">
        <option value="{{ route('students.index') }}" {{ $status == null ? 'selected' : '' }}>All</option>
        <option value="{{ route('students.index', ['status' => 'under_review']) }}" {{ $status == 'under_review' ? 'selected' : '' }}>Pending</option>
        <option value="{{ route('students.index', ['status' => 'accepted']) }}" {{ $status == 'accepted' ? 'selected' : '' }}>Accepted</option>
        <option value="{{ route('students.index', ['status' => 'rejected']) }}" {{ $status == 'rejected' ? 'selected' : '' }}>Rejected</option>
    </select>
    
    <form method="GET" action="{{ route('students.index') }}" class="mb-4 flex justify-end">
        <input type="text"
               name="search"
               placeholder="Search teacher by name..."
               value="{{ request('search') }}"
               class="border border-gray-300 rounded-l-md p-2 w-64 focus:outline-none focus:ring focus:border-blue-400">
        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-r-md hover:bg-blue-700">
          Search
        </button>
      </form>
    </div>
  </div>

  <!-- No Data Section -->
  @if ($students->isEmpty())
    <div id="no-data-view" class="flex flex-col items-center justify-center">
      <h2 class="text-xl font-semibold text-gray-700 mb-4">No Data View</h2>

      <div class="w-60 h-60 bg-white border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400 mb-4 p-4">
        <!-- Illustration -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M20 13V5a2 2 0 00-2-2H6a2 2 0 00-2 2v8m16 0a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4a2 2 0 012-2m16 0h-4a3 3 0 01-6 0H4" />
        </svg>
      </div>

      <p class="text-center text-gray-600 text-lg mb-6">No Data is Held</p>
    </div>
  @else
    <!-- Student Table Section -->
    <div id="student-table" class="overflow-x-auto bg-white shadow-md rounded-lg">
      <table class="min-w-full border border-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">First Name</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Last Name</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Class</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Student Gender</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Status</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Actions</th>
            
        </thead>
        <tbody>
          @foreach ($students as $student)
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-2 border-b text-sm text-gray-600">{{ $student->student_firstName }}</td>
              <td class="px-4 py-2 border-b text-sm text-gray-600">{{ $student->student_lastName }}</td>
              <td class="px-4 py-2 border-b text-sm text-gray-600">{{ $student->classDetail->schoolClass->name ?? 'N/A' }}</td>
              <td class="px-4 py-2 border-b text-sm text-gray-600">{{ $student->student_gender }}</td>

              <td class="px-4 py-2 font-semibold">
                @if($student->status == 'under_review')
                  <span class="text-yellow-600">Pending</span>
                @elseif($student->status == 'accepted')
                  <span class="text-green-600">Approved</span>
                @elseif($student->status == 'rejected')
                  <span class="text-red-600">Rejected</span>
                @endif
              </td>
              <td class="px-4 py-2 border-b flex space-x-2">
                <a href="{{ route('students.show', $student->id) }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 text-xs rounded shadow">View</a>
                <a href="{{ route('students.edit', $student->id) }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 text-xs rounded shadow">Update</a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" 
                          class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 text-xs rounded shadow">
                    Delete
                  </button>
                </form>
            </form>
            <td class="px-4 py-2 border-b flex space-x-2">
                <form action="{{ route('student.updateStatus', $student->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="accepted">
                    <button type="submit" 
                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 text-xs rounded shadow">
                        Approve
                    </button>
                </form>
            
                <form action="{{ route('student.updateStatus', $student->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="rejected">

                     <!-- Reason text field -->
                     <input type="text" name="reasonOfRejection" 
                           placeholder="Reason for dismissal"
                           class="border rounded px-2 py-1 text-sm" required>

                    <button type="submit" 
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 text-xs rounded shadow">
                        Dismiss
                    </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-6 flex justify-center">
        {{ $students->links() }}
      </div>
  @endif

</body>
</html>


  <!-- jQuery Toggle Script -->
  <script>
    $(document).ready(function () {
      // When the blue Add Student button is clicked
      $('#show-table-btn').click(function () {
        $('#no-data-view').hide();
        $('#student-table').fadeIn(); // Smooth reveal
      });
    })
    //   // (Optional) If you want clicking the header button also reveals the table
    //   $('#add-student-btn-link').click(function (e) {
    //     e.preventDefault(); // Prevent redirect for demo
    //     $('#no-data-view').hide();
    //     $('#student-table').fadeIn();
    //   });
    // });
  </script>

</body>
</html>
