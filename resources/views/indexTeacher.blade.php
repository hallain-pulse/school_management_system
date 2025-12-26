<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teachers List</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
      <!-- ✅ Add teacher button always visible -->
      {{-- <a href="{{ route('teachers.create') }}" class="block">
        <button id="add-teacher-btn-link" class="bg-white border border-blue-500 text-blue-600 rounded-full px-4 py-2 shadow-sm hover:bg-blue-100">
          Add Teacher
        </button>
      </a> --}}
      <!-- Show Add Teacher button only if NOT admin -->
        {{-- @auth
        @if(auth()->user()->role && auth()->user()->role->name !== 'admin')
        <a href="{{ route('teachers.create') }}" class="block">
            <button id="add-teacher-btn-link"
                    class="bg-white border border-blue-500 text-blue-600 rounded-full px-4 py-2 shadow-sm hover:bg-blue-100">
            Add Teacher
            </button>
        </a>
        @endif
        @endauth --}}

      <select id="status-filter" onchange="location = this.value;">
        <option value="{{ route('teachers.index') }}" {{ $status == null ? 'selected' : '' }}>All</option>
        <option value="{{ route('teachers.index', ['status' => 'under_review']) }}" {{ $status == 'under_review' ? 'selected' : '' }}>Pending</option>
        <option value="{{ route('teachers.index', ['status' => 'accepted']) }}" {{ $status == 'accepted' ? 'selected' : '' }}>Accepted</option>
        <option value="{{ route('teachers.index', ['status' => 'rejected']) }}" {{ $status == 'rejected' ? 'selected' : '' }}>Rejected</option>
    </select>
    
      {{-- <input type="text" placeholder="Search..." class="border border-gray-300 rounded-full px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-200"> --}}
      <!-- Search Bar -->
<form method="GET" action="{{ route('teachers.index') }}" class="mb-4 flex justify-end">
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
  @if ($teachers->isEmpty())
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
    <div id="teacher-search" class="overflow-x-auto bg-white shadow-md rounded-lg">
      <table class="min-w-full border border-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">First Name</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Last Name</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Geneder</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Degree</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Subject allocated</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Class allocated</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Department</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Status</th>
            <th class="px-4 py-2 border-b text-left text-sm font-semibold text-gray-700">Actions</th>
            
        </thead>
        <tbody>
          @foreach ($teachers as $teacher)
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-2 border-b text-sm text-gray-600">{{ $teacher->first_name }}</td>
              <td class="px-4 py-2 border-b text-sm text-gray-600">{{ $teacher->last_name }}</td>
              <td class="px-4 py-2 border-b text-sm text-gray-600">{{ $teacher->gender }}</td>
              <td>
                @if($teacher->degrees->isNotEmpty())
                    {{ $teacher->degrees->pluck('degrees')->implode(', ') }}
                @else
                    N/A
                @endif
            </td>
            
            
            <td>
                @if($teacher->subjects->isNotEmpty())
                    {{ $teacher->subjects->pluck('subject_name')->implode(', ') }}
                @else
                    N/A
                @endif
            </td>
            
            {{-- <td>
              @if($teacher->classDetail && $teacher->classDetail->schoolClass)
                  {{ $teacher->classDetail->schoolClass->name }}
              @else
                  N/A
              @endif
          </td> --}} 
          <td>
            @if($teacher->allocatedClasses->isNotEmpty())
                {{ $teacher->allocatedClasses->map(function($classDetail) {
                    return $classDetail->schoolClass->name ?? 'Unnamed';
                })->join(', ') }}
            @else
                N/A
            @endif
        </td>
        
        
          
            <td>
                @if($teacher->subjects->isNotEmpty())
                    {{ $teacher->subjects->pluck('department.department')->implode(', ') }}
                @else
                    N/A
                @endif
            </td>
            <td class="px-4 py-2 font-semibold">
                @if($teacher->status == 'under_review')
                  <span class="text-yellow-600">Pending</span>
                @elseif($teacher->status == 'accepted')
                  <span class="text-green-600">Approved</span>
                @elseif($teacher->status == 'rejected')
                  <span class="text-red-600">Rejected</span>
                @endif
              </td>
            
              <td class="px-4 py-2 border-b flex space-x-2">
                <a href="{{ route('teachers.show', $teacher->id) }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 text-xs rounded shadow">View</a>
                <a href="{{ route('teachers.edit', $teacher->id) }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 text-xs rounded shadow">Update</a>
                <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" 
                          class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 text-xs rounded shadow">
                    Delete
                  </button>
                </form>
                <td class="px-4 py-2 border-b flex space-x-2">
                    <form action="{{ route('teachers.updateStatus', $teacher->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="accepted">
                        <button type="submit" 
                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 text-xs rounded shadow">
                            Approve
                        </button>
                    </form>
                
                    <form action="{{ route('teachers.updateStatus', $teacher->id) }}" method="POST">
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
                    <a href="{{ route('admin.teacher.attendance.summary', $teacher->id) }}"
                      class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 text-xs rounded shadow">
                      Attendance
                   </a>
                </td>
                
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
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

    <!-- jQuery for Status Filter -->
  
    $(document).ready(function () {
      $('#status-filter').change(function () {
        let status = $(this).val();
        if(status === 'all'){
          $('.teacher-row').show();
        } else {
          $('.teacher-row').hide();
          $('.teacher-row[data-status="'+status+'"]').show();
        }
      });

      $('#teacher-search').on('keyup', function() {
    const value = $(this).val().toLowerCase().trim();
    
    $('table tbody tr').each(function() {
      const rowText = $(this).text().toLowerCase();
      $(this).toggle(rowText.indexOf(value) > -1);
    });
  });
    });
  
  </script>

</body>
</html>
