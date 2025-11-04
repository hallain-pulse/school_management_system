<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Admission Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  {{-- <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> --}}
  
</head>
<body class="bg-gray-100 py-10">
  <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-center text-blue-700">Student Admission Form</h1>

   

    <form id="multiStepForm" action="{{ route('student-admission.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- 🔒 Hidden Inputs (for Step 1 values) -->
      <input type="hidden" name="student_firstName" id="hidden_student_firstName">
      <input type="hidden" name="student_lastName" id="hidden_student_lastName">
      <input type="hidden" name="student_email" id="hidden_student_email">
      <input type="hidden" name="student_dob" id="hidden_student_dob">
      <input type="hidden" name="student_gender" id="hidden_student_gender">
      <input type="hidden" name="student_class" id="hidden_student_class">
      <input type="hidden" name="student_postal_address" id="hidden_student_postal_address">
      <input type="hidden" name="student_postal_code" id="hidden_student_postal_code">
      <input type="hidden" name="student_district" id="hidden_student_district">
      <input type="hidden" name="student_province" id="hidden_student_province">

      <!-- STEP 1: Student admisson Info -->
      <div id="student-section" >
        <div class="space-y-6">
   

            <div class="flex justify-center mb-6">
                <label for="profileImage"
                  class="relative w-52 h-52 border-2 border-dashed border-gray-400 rounded-full flex items-center justify-center cursor-pointer overflow-hidden group">
                  <p id="profileImage-error" class="text-red-500 text-sm mt-1 hidden">Please upload a valid image (jpg, jpeg, png, gif)</p>
                  <!-- Placeholder text inside the circle -->
                  <div id="defaultIcon" class="text-center z-10 pointer-events-none">
                    <div class="text-4xl text-gray-400 mb-1">+</div>
                    <div class="text-gray-500 font-medium">Upload Image</div>
                  </div>
              
                  <!-- Hidden file input -->
                  <input type="file" name="profile_image" id="profileImage" accept="image/*"
                    class="absolute inset-0 opacity-0 cursor-pointer z-20">
              
                  <!-- Preview Image (circle-shaped) -->
                  <img id="previewImage" class="absolute w-full h-full object-cover rounded-full hidden" />
                </label>
              </div>
              
              

              
          <div>
            <label class="block font-medium mb-1">First Name</label>
            <input type="text" id="student_firstName"  class="w-full border-gray-300 rounded-md p-2 border" required>
          </div>

          <div>
            <label class="block font-medium mb-1">Last Name</label>
            <input type="text" id="student_lastName"  class="w-full border-gray-300 rounded-md p-2 border" required>
          </div>

          <div>
            <label class="block font-medium mb-1">Email</label>
            <input id="student_email" type="email"  class="w-full border-gray-300 rounded-md p-2 border">
            <p id="email-student-error" class="text-red-500 text-sm mt-1 hidden">Please enter a valid email.</p>
          </div>

          <div class="flex space-x-4">
            <div class="w-1/2">
              <label class="block font-medium mb-1">Date of Birth</label>
              <input type="date" id="student_dob"  class="w-full border-gray-300 rounded-md p-2 border" required>
            </div>

            
            <div class="w-1/2">
              <label class="block font-medium mb-1">Gender</label>
              <select  id="student_gender" class="w-full border-gray-300 rounded-md p-2 border" required>
                <option value="">Select</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block font-medium mb-1">Upload Previous School Certificate</label>
            <input type="file" id="upload_certificate" name="certificate" class="w-full border-gray-300 rounded-md p-2 border bg-white">
          </div>

          {{-- <div> (1 Nov )
            <label for="class_id" class="block font-medium text-gray-700">Class Applying For</label>
            <select name="class_id" id="class_id" class="w-full border-gray-300 rounded-md p-2 border">
                <option value="">-- Select Class --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">
                        {{ $class->name ?? $class->class }}
                    </option>
                @endforeach
            </select>
            
            
        </div> --}}

        <div>
            <label for="class_id" class="block font-medium text-gray-700">Class Applying For</label>
            <select name="class_id" id="class_id" class="w-full border-gray-300 rounded-md p-2 border" required>
              <option value="">-- Select Class --</option>
              @foreach($classes as $class)
                <option value="{{ $class->id }}">{{ $class->name }}</option>
              @endforeach
            </select>
          </div>
          

          {{-- <div>
            <label class="block font-medium mb-1">Class Applying For</label>
            <select  id="student_class" class="w-full border-gray-300 rounded-md p-2 border" required>
              <option value="">Select Class</option>
              <option>Nursery</option>
              <option>KG</option>
              <option>1st</option>
              <option>2nd</option>
              <option>3rd</option>
              <option>4th</option>
              <option>5th</option>
              <option>6th</option>
              <option>7th</option>
              <option>8th</option>
              <option>9th</option>
              <option>10th</option>
            </select>
            <p id="class_applying_error" class="text-red-500 text-sm mt-1 hidden">Please select a class.</p>
          </div> --}}

          

          <div>
            <label id="postal_address" class="block font-medium mb-1">Postal Address</label>
            <textarea id="student_postal_address"  rows="3" class="w-full border-gray-300 rounded-md p-2 border" required></textarea>
          </div>

          <div class="flex space-x-4">
            <div class="w-1/3">
              <label class="block font-medium mb-1">Postal Code</label>
              <input type="text" id="student_postal_code"  class="w-full border-gray-300 rounded-md p-2 border" required>
            </div>
            <div class="w-1/3">
              <label class="block font-medium mb-1">District</label>
              <input type="text" id="student_district"  class="w-full border-gray-300 rounded-md p-2 border" required>
            </div>
            <div class="w-1/3">
              <label class="block font-medium mb-1">Province</label>
              <input type="text" id="student_province"  class="w-full border-gray-300 rounded-md p-2 border" required>
            </div>
          </div>
        </div>

        

        <!-- NEXT Button -->
        <div class="flex justify-between mt-8">
            <!-- Back Button -->
            <a href="/sss">
              <button type="button" class="bg-gray-500 text-white py-2 px-6 rounded-lg shadow hover:bg-gray-600">
                Back
              </button>
            </a>  
          
            <!-- Next Button -->
            <button type="button" id="next-to-parent" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow">
              Next
            </button>
          </div>
      </div>

      
      <!-- STEP 2: Parent Info -->
<div id="parent-section" >
    <div class="space-y-6" >
      <h2 class="text-xl font-semibold text-gray-700 mb-2">Parent / Guardian Details</h2>
  
      <!-- First Name / Last Name (Always visible) -->
      <div class="flex space-x-4">
        <div class="w-1/2">
          <label class="block font-medium mb-1">First Name</label>
          <input id="parent_firstName" type="text" name="parent_first_name" class="w-full border-gray-300 rounded-md p-2 border">
        </div>
        <div class="w-1/2">
          <label class="block font-medium mb-1">Last Name</label>
          <input id="parent_lastName" type="text" name="parent_last_name" class="w-full border-gray-300 rounded-md p-2 border">
        </div>
      </div>
  
      

      <!-- CNIC -->
      <div>
        <label class="block font-medium mb-1">CNIC</label>
        <input type="text" id="cnic" name="cnic" class="w-full border-gray-300 rounded-md p-2 border" placeholder="xxxxx-xxxxxxx-x">
      </div>

      <div>
        <label class="block font-medium mb-1">Are Parents Alive?</label>
        <div class="flex items-center space-x-6">
          <label class="inline-flex items-center">
            <input type="radio" id="alive_yes" name="parents_alive" value="1"> Yes

           
          </label>
          <label class="inline-flex items-center">
            <input type="radio" id="alive_no" name="parents_alive" value="0"> No

            
          </label>
        </div>
      </div>
  
      <!-- Relationship Dropdown -->
      <div class="w-full">
        <label class="block font-medium mb-1">Relationship</label>
        <select id="relationship" name="relationship" class="w-full border-gray-300 rounded-md p-2 border">
          <option value="">Select</option>
          <option value="Father">Father</option>
          <option value="Mother">Mother</option>
          <option value="Guardian">Guardian</option>
        </select>
      </div>
  
      <!-- Guardian Additional Fields -->
      <div id="guardian-extra" class="hidden space-y-4">

        <div>
            <label class="block font-medium mb-1">Guardian First Name</label>
            <input id="guardian-first-name" type="text" name="guardian_first_name" class="w-full border-gray-300 rounded-md p-2 border">
          </div>
          <div>
            <label class="block font-medium mb-1">Guardian Last Name</label>
            <input id="guardian-last-name" type="text" name="guardian_last_name" class="w-full border-gray-300 rounded-md p-2 border">
          </div>
        <div>
          <label class="block font-medium mb-1">Guardian's Relation Detail (e.g., Uncle, Aunt)</label>
          <input id="guardian-relation" type="text" name="guardian_relation_detail" class="w-full border-gray-300 rounded-md p-2 border">
        </div>
        <div>
            <label class="block font-medium mb-1">CNIC</label>
            <input id="guardian-cnic" type="text" name="guardian_cnic" class="w-full border-gray-300 rounded-md p-2 border" placeholder="xxxxx-xxxxxxx-x">
          </div>
      </div>
  
      <!-- Contact -->
      <div>
        <label class="block font-medium mb-1">Contact Number</label>
        <input id="contact-name"type="text" name="parent_contact" class="w-full border-gray-300 rounded-md p-2 border">
      </div>

      
      
  
      <!-- Email -->
      <div>
        <label class="block font-medium mb-1">Email</label>
        <input id="email-parent" type="email" name="parent_email" class="w-full border-gray-300 rounded-md p-2 border">
      </div>
  
      <!-- Certificate -->
      
  
      <!-- Terms -->
      <div class="flex items-center space-x-2 mt-4">
        <input id="term-condition" type="checkbox" name="terms" value="1" required class="w-4 h-4 text-blue-600 border-gray-300 rounded">
        <label class="text-sm text-gray-700">I agree to the terms and conditions.</label>
      </div>
    </div>
  
    <!-- Buttons -->
    <div class="flex justify-between mt-8">
      <button type="button" id="back-to-student" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg shadow">
        Back
      </button>
  
      <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow">
        Submit
      </button>
    </div>
  </div>
  
  @if(session('success'))
  <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
    {{ session('success') }}
  </div>
@endif

    </form>

  <!-- jQuery Logic -->
  <script>
    $(document).ready(function () {
  // Multi-step logic
  // Hide parent section initially (in case HTML class is removed)
  $('#parent-section').hide();
  // Move from student → parent
  $('#next-to-parent').click(function () {
    // Copy student data into hidden fields
    $('#hidden_student_firstName').val($('#student_firstName').val());
        $('#hidden_student_lastName').val($('#student_lastName').val());
        $('#hidden_student_email').val($('#student_email').val());
        $('#hidden_student_dob').val($('#student_dob').val());
        $('#hidden_student_gender').val($('#student_gender').val());
        $('#hidden_student_class').val($('#student_class').val());
        $('#hidden_student_postal_address').val($('#student_postal_address').val());
        $('#hidden_student_postal_code').val($('#student_postal_code').val());
        $('#hidden_student_district').val($('#student_district').val());
        $('#hidden_student_province').val($('#student_province').val());

        // ✅ Debugging
  console.log("Hidden Inputs Data (before submit):", {
    student_firstName: $('#hidden_student_firstName').val(),
    student_lastName: $('#hidden_student_lastName').val(),
    student_email: $('#hidden_student_email').val(),
    student_dob: $('#hidden_student_dob').val(),
    student_gender: $('#hidden_student_gender').val(),
    student_class: $('#hidden_student_class').val(),
    student_postal_address: $('#hidden_student_postal_address').val(),
    student_postal_code: $('#hidden_student_postal_code').val(),
    student_district: $('#hidden_student_district').val(),
    student_province: $('#hidden_student_province').val(),
  });
 $('#student-section').hide();
 $('#parent-section').show();
  });

  // Back to student section
  $('#back-to-student').click(function () {
    $('#parent-section').hide();
     $('#student-section').show();
  });
    });

    // Guardian fields toggle
  // Guardian conditional field
  $('#relationship').on('change', function () {
    const selected = $(this).val();
    if (selected === 'Guardian') {
      $('#guardian-extra').slideDown(300);
    } else {
      $('#guardian-extra').slideUp(200);
    }
  });


// $('#alive-yes').on('change', function () {
//   if ($(this).is(':checked')) {
//     $('#alive-no').prop('checked', false);
//   }
// });

// $('#alive-no').on('change', function () {
//   if ($(this).is(':checked')) {
//     $('#alive-yes').prop('checked', false);
//   }
// });



  $(document).ready(function () {
    $('#profileImage').change(function (e) {
      const file = e.target.files[0];
        console.log(e.target.result,'profile image ===',file);
      if (file) {
        const reader = new FileReader();

        reader.onload = function (e) {
          // Set image source
          console.log(e.target.result,'profile image ===');
          $('#previewImage').attr('src', e.target.result).removeClass('hidden');
          
          // Hide default icon
          $('#defaultIcon').addClass('hidden');
        };
        reader.readAsDataURL(file);
      }
    });
  });

//   $('form').on('submit', function(e) {
//     //e.preventDefault(); // stop actual submit for testing

//     let formData = $(this).serializeArray();
//     console.log("Form Data Submitted:", formData);

//     // // if you want key:value object
//     // let dataObj = {};
//     // formData.forEach(function(item) {
//     //     dataObj[item.name] = item.value;
//     // });
//     // console.log("Form Data (object):", dataObj);

//     // 🔹 when testing is done, remove e.preventDefault() to allow real submit
// });

$('#multiStepForm').on('submit', function(){
    $('#submitBtn').prop('disabled', true).text('Submitting...');
});




  </script>
   @if(session('success'))
   <div class="alert alert-success mb-4 p-4 text-green-800 bg-green-100 border border-green-300 rounded-lg text-center">
     {{ session('success') }}
   </div>
 
   <script>
     setTimeout(() => {
       const alert = document.querySelector('.alert-success');
       if (alert) alert.remove();
     }, 4000);
   </script>
 @endif
 
</body>
</html>
