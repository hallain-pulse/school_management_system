<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Student Admission</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100 py-10">
  <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-center text-blue-700">Edit Student Admission</h1>

    <form id="multiStepEditForm" action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <!-- STEP 1: Student Info -->
      <div id="student-section">
        <div class="space-y-6">

          <!-- Profile Image -->
          <div class="flex justify-center mb-6">
            <label for="profileImage" class="relative w-52 h-52 border-2 border-dashed border-gray-400 rounded-full flex items-center justify-center cursor-pointer overflow-hidden group">
              <!-- preview or placeholder -->
              @if($student->profile_image)
                <img id="previewImage" src="{{ asset('storage/' . $student->profile_image) }}" class="absolute w-full h-full object-cover rounded-full" />
              @else
                <div id="defaultIcon" class="text-center z-10 pointer-events-none">
                  <div class="text-4xl text-gray-400 mb-1">+</div>
                  <div class="text-gray-500 font-medium">Upload Image</div>
                </div>
                <img id="previewImage" class="absolute w-full h-full object-cover rounded-full hidden" />
              @endif

              <input type="file" name="profile_image" id="profileImage" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20">
            </label>
            <!-- keep old path in hidden so we can keep it when no new file uploaded -->
            <input type="hidden" name="old_profile_image" value="{{ $student->profile_image }}">
          </div>

          <!-- Names -->
          <div>
            <label class="block font-medium mb-1">First Name</label>
            <input type="text" name="student_firstName" value="{{ old('student_firstName', $student->student_firstName) }}" class="w-full border-gray-300 rounded-md p-2 border" required>
          </div>

          <div>
            <label class="block font-medium mb-1">Last Name</label>
            <input type="text" name="student_lastName" value="{{ old('student_lastName', $student->student_lastName) }}" class="w-full border-gray-300 rounded-md p-2 border" required>
          </div>

          <!-- Email + DOB + Gender -->
          <div>
            <label class="block font-medium mb-1">Email</label>
            <input type="email" name="student_email" value="{{ old('student_email', $student->student_email) }}" class="w-full border-gray-300 rounded-md p-2 border">
          </div>

          <div class="flex space-x-4">
            <div class="w-1/2">
              <label class="block font-medium mb-1">Date of Birth</label>
              <input type="date" name="student_dob" value="{{ old('student_dob', optional($student->student_dob)->format('Y-m-d')) }}" class="w-full border-gray-300 rounded-md p-2 border">
            </div>

            <div class="w-1/2">
              <label class="block font-medium mb-1">Gender</label>
              <select name="student_gender" class="w-full border-gray-300 rounded-md p-2 border">
                <option value="">Select</option>
                <option value="Male" {{ old('student_gender', $student->student_gender) == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('student_gender', $student->student_gender) == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ old('student_gender', $student->student_gender) == 'Other' ? 'selected' : '' }}>Other</option>
              </select>
            </div>
          </div>

          <!-- Certificate (previous school) preview + upload -->
          <div>
            <label class="block font-medium mb-1">Upload Previous School Certificate</label>
            @if($student->certificate)
              {{-- show pdf or image inline when available --}}
              @if(Str::endsWith($student->certificate, ['.pdf']))
                <iframe src="{{ asset('storage/' . $student->certificate) }}" class="w-full h-48 border rounded mb-2"></iframe>
              @else
                <img src="{{ asset('storage/' . $student->certificate) }}" class="w-full max-w-md rounded mb-2">
              @endif
            @endif
            <input type="file" name="certificate" id="upload_certificate" class="w-full border-gray-300 rounded-md p-2 border bg-white">
            <input type="hidden" name="old_certificate" value="{{ $student->certificate }}">
          </div>

          <!-- Class Applying For (dropdown) -->
          <div>
            <label for="class_id" class="block text-gray-600 mb-1">Class Applying For</label>
            <select name="class_id" id="class_id" class="w-full px-4 py-2 border rounded-md" required>
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ (int) old('class_id', $student->class_id) === (int) $class->id ? 'selected' : '' }}>
                      {{ $class->class }}
                    </option>
                @endforeach
            </select>
          </div>

          <!-- Postal address, code, district, province -->
          <div>
            <label id="postal_address" class="block font-medium mb-1">Postal Address</label>
            <textarea name="student_postal_address" rows="3" class="w-full border-gray-300 rounded-md p-2 border" required>{{ old('student_postal_address', $student->student_postal_address) }}</textarea>
          </div>

          <div class="flex space-x-4">
            <div class="w-1/3">
              <label class="block font-medium mb-1">Postal Code</label>
              <input type="text" name="student_postal_code" value="{{ old('student_postal_code', $student->student_postal_code) }}" class="w-full border-gray-300 rounded-md p-2 border" required>
            </div>
            <div class="w-1/3">
              <label class="block font-medium mb-1">District</label>
              <input type="text" name="student_district" value="{{ old('student_district', $student->student_district) }}" class="w-full border-gray-300 rounded-md p-2 border" required>
            </div>
            <div class="w-1/3">
              <label class="block font-medium mb-1">Province</label>
              <input type="text" name="student_province" value="{{ old('student_province', $student->student_province) }}" class="w-full border-gray-300 rounded-md p-2 border" required>
            </div>
          </div>

        </div>

        <!-- Next button -->
        <div class="flex justify-between mt-8">
          <a href="/sss">
            <button type="button" class="bg-gray-500 text-white py-2 px-6 rounded-lg shadow hover:bg-gray-600">Back</button>
          </a>
          <button type="button" id="next-to-parent" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow">Next</button>
        </div>
      </div>

      <!-- STEP 2: Parent / Guardian -->
      <div id="parent-section" style="display:none;" class="mt-8 space-y-6">
        <h2 class="text-xl font-semibold text-gray-700 mb-2">Parent / Guardian Details</h2>

        <div class="flex space-x-4">
          <div class="w-1/2">
            <label class="block font-medium mb-1">Parent First Name</label>
            <input id="parent_firstName" name="parent_first_name" type="text" value="{{ old('parent_first_name', $student->parent_first_name) }}" class="w-full border-gray-300 rounded-md p-2 border">
          </div>
          <div class="w-1/2">
            <label class="block font-medium mb-1">Parent Last Name</label>
            <input id="parent_lastName" name="parent_last_name" type="text" value="{{ old('parent_last_name', $student->parent_last_name) }}" class="w-full border-gray-300 rounded-md p-2 border">
          </div>
        </div>

        <div>
          <label class="block font-medium mb-1">CNIC</label>
          <input type="text" id="cnic" name="cnic" value="{{ old('cnic', $student->cnic) }}" class="w-full border-gray-300 rounded-md p-2 border" placeholder="xxxxx-xxxxxxx-x">
        </div>

        <div>
          <label class="block font-medium mb-1">Are Parents Alive?</label>
          <div class="flex items-center space-x-6">
            <label class="inline-flex items-center">
              <input type="radio" id="alive_yes" name="parents_alive" value="1" {{ old('parents_alive', $student->parents_alive) ? 'checked' : '' }}> <span class="ml-2">Yes</span>
            </label>
            <label class="inline-flex items-center">
              <input type="radio" id="alive_no" name="parents_alive" value="0" {{ old('parents_alive', $student->parents_alive) == 0 ? 'checked' : '' }}> <span class="ml-2">No</span>
            </label>
          </div>
        </div>

        <div class="w-full">
          <label class="block font-medium mb-1">Relationship</label>
          <select id="relationship" name="relationship" class="w-full border-gray-300 rounded-md p-2 border">
            <option value="">Select</option>
            <option value="Father" {{ old('relationship', $student->relationship) == 'Father' ? 'selected' : '' }}>Father</option>
            <option value="Mother" {{ old('relationship', $student->relationship) == 'Mother' ? 'selected' : '' }}>Mother</option>
            <option value="Guardian" {{ old('relationship', $student->relationship) == 'Guardian' ? 'selected' : '' }}>Guardian</option>
          </select>
        </div>

        <!-- Guardian Extra (hidden unless relationship = Guardian) -->
        <div id="guardian-extra" class="{{ old('relationship', $student->relationship) == 'Guardian' ? '' : 'hidden' }} space-y-4">
          <div>
            <label class="block font-medium mb-1">Guardian First Name</label>
            <input id="guardian-first-name" name="guardian_first_name" type="text" value="{{ old('guardian_first_name', $student->guardian_first_name) }}" class="w-full border-gray-300 rounded-md p-2 border">
          </div>
          <div>
            <label class="block font-medium mb-1">Guardian Last Name</label>
            <input id="guardian-last-name" name="guardian_last_name" type="text" value="{{ old('guardian_last_name', $student->guardian_last_name) }}" class="w-full border-gray-300 rounded-md p-2 border">
          </div>
          <div>
            <label class="block font-medium mb-1">Guardian's Relation Detail</label>
            <input id="guardian-relation" name="guardian_relation_detail" type="text" value="{{ old('guardian_relation_detail', $student->guardian_relation_detail) }}" class="w-full border-gray-300 rounded-md p-2 border">
          </div>
          <div>
            <label class="block font-medium mb-1">Guardian CNIC</label>
            <input id="guardian-cnic" name="guardian_cnic" type="text" value="{{ old('guardian_cnic', $student->guardian_cnic) }}" class="w-full border-gray-300 rounded-md p-2 border" placeholder="xxxxx-xxxxxxx-x">
          </div>
        </div>

        <div>
          <label class="block font-medium mb-1">Contact Number</label>
          <input id="contact-name" name="parent_contact" type="text" value="{{ old('parent_contact', $student->parent_contact) }}" class="w-full border-gray-300 rounded-md p-2 border">
        </div>

        <div>
          <label class="block font-medium mb-1">Email</label>
          <input id="email-parent" name="parent_email" type="email" value="{{ old('parent_email', $student->parent_email) }}" class="w-full border-gray-300 rounded-md p-2 border">
        </div>

        <!-- Terms (keep for completeness, but optional here) -->
        <div class="flex items-center space-x-2 mt-4">
          <input id="term-condition" type="checkbox" name="terms" value="1" {{ old('terms', $student->terms) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded">
          <label class="text-sm text-gray-700">I agree to the terms and conditions.</label>
        </div>

        <!-- Buttons -->
        <div class="flex justify-between mt-8">
          <button type="button" id="back-to-student" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg shadow">Back</button>
          <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow">Update</button>
        </div>
      </div>

    </form>

    @if(session('success'))
      <div class="bg-green-100 text-green-800 p-3 rounded mt-6">
        {{ session('success') }}
      </div>
    @endif
  </div>

  <!-- jQuery Logic -->
  <script>
    $(function () {
      // initial state
      $('#parent-section').hide();
      $('#guardian-extra').toggle( $('#relationship').val() === 'Guardian' );

      // Next button -> copy no longer needed since this is edit (values are inputs already)
      $('#next-to-parent').on('click', function () {
        $('#student-section').hide();
        $('#parent-section').show();
        // scroll to top
        window.scrollTo(0,0);
      });

      // Back to student
      $('#back-to-student').on('click', function () {
        $('#parent-section').hide();
        $('#student-section').show();
        window.scrollTo(0,0);
      });

      // relationship toggle
      $('#relationship').on('change', function () {
        if ($(this).val() === 'Guardian') {
          $('#guardian-extra').slideDown(200);
        } else {
          $('#guardian-extra').slideUp(200);
        }
      });

      // Profile image preview
      $('#profileImage').on('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (ev) {
          $('#previewImage').attr('src', ev.target.result).removeClass('hidden');
          $('#defaultIcon').addClass('hidden');
        };
        reader.readAsDataURL(file);
      });

      // disable submit button on submit to prevent double-post
      $('#multiStepEditForm').on('submit', function () {
        $('#submitBtn').prop('disabled', true).text('Updating...');
      });
    });
  </script>
</body>
</html>
