<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Application Form</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">
  <div class="max-w-3xl mx-auto bg-white p-8 rounded shadow">
    <form id = "teachers_form" name = "teachers_form" action="{{ route('teacher-admission.store') }}"method="POST" enctype="multipart/form-data">
        @csrf
    
        <!-- Progress Bar -->
<div class="flex items-center justify-center mb-8">
    <div class="flex items-center">
      <div id="step-1" class="w-10 meh-10 flex items-center justify-center rounded-full border-2 border-gray-400 bg-gray-200 text-gray-600 font-bold">1</div>
      <div class="w-16 h-1 bg-gray-400"></div>
    </div>
  
    <div class="flex items-center">
      <div id="step-2" class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-gray-400 bg-gray-200 text-gray-600 font-bold">2</div>
      <div class="w-16 h-1 bg-gray-400"></div>
    </div>
  
    <div class="flex items-center">
      <div id="step-3" class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-gray-400 bg-gray-200 text-gray-600 font-bold">3</div>
      <div class="w-16 h-1 bg-gray-400"></div>
    </div>
  
    <div>
      <div id="step-4" class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-gray-400 bg-gray-200 text-gray-600 font-bold">4</div>
    </div>
  </div>

            <!-- HIDDEN INPUTS for IMPLODE/EXPLODE -->
            <input type="hidden" id="skillsHidden" name="skills[]">
            <input type="hidden" id="academicHidden" name="academic">
            <input type="hidden" id="experienceHidden" name="experience">
            
  
      <!-- INTRO SECTION -->
      <div id="intro-section" class="block">
        <h2 class="text-2xl text-center font-bold text-blue-700 mb-4">Personal Details</h2>


        <div class="flex justify-center mb-6">
            <label for="profileImage" name= "profile_image"
              class="relative w-52 h-52 border-2 border-dashed border-gray-400 rounded-full flex items-center justify-center cursor-pointer overflow-hidden group">
          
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
          
        <div class="mb-4">
          <label class="block font-medium">First Name</label>
          <input id="firstName" name="first_name" type="text" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Last Name</label>
            <input id="lastName" name="last_name" type="text" class="w-full border p-2 rounded" required>
          </div>
  

        <div class="mb-4">
          <label class="block font-medium">Date of Birth</label>
          <input id="dob" name="dob" type="date" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-medium mb-1">CNIC</label>
            <input id="cnic" type="text" name="cnic" class="w-full border-gray-300 rounded-md p-2 border" placeholder="xxxxx-xxxxxxx-x">
          </div>

          <div>
            <label class="block font-medium mb-1">Email</label>
            <input id="email" type="email" name="email" class="w-full border-gray-300 rounded-md p-2 border">
          </div>
      

        <div class="mb-4">
          <label class="block font-medium">Gender</label>
          <select id="gender" name="gender" class="w-full border p-2 rounded" required>
            <option value="">Select</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
          </select>
        </div>

     <!-- Classes You Can Teach -->
     {{-- <div class="mb-6 relative">
        <label id="classesYouCanTeach" class="block text-gray-700 font-semibold mb-2">Classes You Can Teach</label>
      
        <!-- Trigger Button -->
        <button id="classToggle" type="button" class="w-full border px-4 py-2 rounded bg-white text-left">
            <span id="classLabel">Select Classes</span>
          </button>
        
      
        <!-- Dropdown -->
        <div id="classDropdown" class="absolute bg-white border  rounded mt-2 w-full shadow hidden ">
          <label class="block"><input type="checkbox" class="class-option mr-2" value="6th">Math</label>
          <label class="block"><input type="checkbox" class="class-option mr-2" value="7th">English</label>
          <label class="block"><input type="checkbox" class="class-option mr-2" value="8th">Science</label>
          <label class="block"><input type="checkbox" class="class-option mr-2" value="9th">Physics</label>
          <label class="block"><input type="checkbox" class="class-option mr-2" value="10th">Chemistry</label>
        </div>
      </div> --}}
      
  

        <!-- Subjects You Can Teach -->
        <div class="mb-6 relative">
            <label id="subjectsYouCanTeach" class="block text-gray-700 font-semibold mb-2" name="subjects_you_can_teach[]">Subjects You Can Teach</label>
          
            <!-- Trigger Button -->
            <button id="subjectToggle" type="button" class="w-full border px-4 py-2 rounded bg-white text-left">
                <span id="subjectLabel">Select Subjects</span>
              </button>
            
          
            <!-- Dropdown -->
            <div id="subjectDropdown" class="absolute bg-white border  rounded mt-2 w-full shadow hidden ">
              <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="Math">Math</label>
              <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="English">English</label>
              <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="Science">Science</label>
              <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="Physics">Physics</label>
              <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="Chemistry">Chemistry</label>
            </div>
          </div>
          

        <div class="mb-4">
          <label  class="block font-medium">Available From</label>
          <input id="classesYouCanTeach"  name="available_from" type="date" class="w-full border p-2 rounded">
        </div>

        <div class="flex justify-between mt-6">
            <button type="button" id="intro-next" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
         <a href="/sss" class="block">   <button type="button"  class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>  </a>  
          </div>
      </div>

      <!-- Skills Section -->
      
        <div id="skills-section" class="hidden" >
            <h2 class="text-2xl font-bold text-blue-700 text-center mb-4">Skills</h2>
            
            <!-- Input + Button -->
            <div id="skills-field">
                <div class="flex gap-2">
                    <input id="skillInput" name= "skills" type="text" placeholder="Enter skill"
                        class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" />
                        <button type="button" id="addSkill" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                     +
                    </button>
                </div>
        
            <!-- Skills List -->
                <div id="skillsList" class="mt-4 flex flex-wrap gap-2"></div>

        <div class="flex justify-between mt-6">
            <button type="button" id="skills-back" class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>
            <button type="button" id="skills-next" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
          </div>
        </div>
      </div>



      <!-- ACADEMIC SECTION -->

      <div id="academic-section" class="hidden">
        <h2 class="text-2xl font-bold text-blue-700 text-center mb-4">Academic Details</h2>
        <div id="academic-fields">
          <div class="academic-entry border p-4 mb-4 rounded relative">
            <button type="button" class="remove-academic absolute top-2 right-2 text-red-500 text-xl"> − </button>

            <div class="mb-4">
              <label class="block font-medium">Degree</label>
              <select name="degree_id[]" class="w-full border p-2 rounded">
                  <option value="">-- Select Degree --</option>
                  @foreach($degrees as $degree)
                      <option value="{{ $degree->id }}">{{ $degree->degrees }}</option>
                  @endforeach
              </select>
          </div>
          


            <div class="mb-4 flex space-x-4">
                <div class="w-1/2">
                  <label class="block font-medium">From</label>
                  <input type="date" id="from-date" name="academic_from_dates[]" class=" fromInput w-full border p-2 rounded" >
                </div>
                <div class="w-1/2">
                  <label class="block font-medium">To</label>
                  <input type="date" id="to-date" name="academic_to_dates[]" class=" toInput w-full border p-2 rounded">
                </div>
              </div>

            

            <div class="flex space-x-4 mb-4">
              <div class="w-1/2">
                <label class="block font-medium mb-1"> Subjects</label>
                <input type="text" id="subjects" name="major_subjects[]" class=" subjectsInput w-full border rounded p-2">
              </div>  
            </div>

            <div>
              <label class="block font-medium mb-1">Institution Name</label>
              <input type="text" id="institutionName" name="institutions[]" class="institutionInput w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium mb-1">Grade Achieved</label>
                <input type="text" id="grade_achieved" name="grades[]" class=" gradeInput w-1/2 border rounded p-2">
              </div>
  
          </div>
        </div>

        <button type="button" id="add-academic" class="bg-green-500 text-white px-3 py-1 rounded mb-4">+ Add More</button>

        <div class="flex justify-between mt-6">
          <button type="button" id="academic-back" class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>
          <button type="button" id="academic-next" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
        </div>
      </div>

      <!-- EXPERIENCE SECTION -->
      <div id="experience-section" class="hidden">
        <h2 class="text-2xl font-bold text-blue-700 text-center mb-4">Experience Details</h2>
            <div id="experience-fields">
                <div class="experience-entry border p-4 mb-4 rounded relative">
                    <button type="button" class="remove-experience absolute top-2 right-2 text-red-500 text-xl">−</button>

                 <div class="mb-4">
                     <label class="block font-medium">Organization/ Company</label>
                     <input type="text" id="organization-company" name="organizations[]" class="orgInput w-full border p-2 rounded">
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Title/ Position</label>
                    <input type="text" id="title-position" name="titles[]" class="titleInput w-full border p-2 rounded">
                </div>
  
                 <div class="mb-4 flex space-x-4">
                    <div class="w-1/2">
                        <label class="block font-medium">From</label>
                         <input type="date" id="from-date" name="experience_from_dates[]" class="expFromInput w-full border p-2 rounded" >
                    </div>
                 <div class="w-1/2">
                     <label class="block font-medium">To</label>
                    <input type="date" id="to-date" name="experience_to_dates[]" class="expToInput w-full border p-2 rounded" >
                </div>


                <div>
                    <label class="block font-medium mb-1">Experience Certificate</label>
                    <input type="file" id="experience-certificate" name="certificates[]" class="w-full border-gray-300 rounded-md p-2 border bg-white" multiple>
                </div>
          
          </div>
        </div>

        <button type="button" id="add-experience" class="bg-green-500 text-white px-3 py-1 rounded mb-4">+ Add More</button>


        <div class="flex justify-between mt-6">
          <button type="button" id="experience-back" class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>
          <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Submit</button>
        </div>
      </div>
      </div>
      {{-- <div>
        <label>Academic</label>
        <input type="text" id="academicInput" placeholder="Enter academic">
        <button type="button" id="addAcademic">Add</button>
        <div id="academicList"></div>
        <div id="academicHiddenInputs"></div>
    </div> --}}
    </form>

  </div>

    <script>
        $(document).ready(function () {
           //const academicData = [];
                $('#intro-next').click(function () {
                    console.log($("#teacherForm").serialize());
            
                $('#intro-section').addClass('hidden');
                $('#skills-section').removeClass('hidden');
            });

            $('#skills-back').click(function () {
                $('#skills-section').addClass('hidden');
                $('#intro-section').removeClass('hidden');
            });

            $('#skills-next').click(function () {
                $('#skills-section').addClass('hidden');
                $('#academic-section').removeClass('hidden');
            });
            
            $('#academic-next').click(function () {

                
                // const academicData = [];
                // $('.academic-entry').each(function () {
                //     const degree = $(this).find('input[name="degree[]"]').val();
                //     const fromDate = $(this).find('input[name="from_date[]"]').val();
                //     const toDate = $(this).find('input[name="to_date[]"]').val();
                //     const subjects = $(this).find('input[name="major_subjects[]"]').val();
                //     const institution = $(this).find('input[name="institution[]"]').val();
                //     const grade = $(this).find('input[name="grade_achieved[]"]').val();

                //     academicData.push({
                //         degree: degree,
                //         from: fromDate,
                //         to: toDate,
                //         subjects: subjects,
                //         institution: institution,
                //         grade: grade
                //     });

                // Do something with academicData
              //  console.log('test academic data ===',academicData); // <- This logs the data to console
                $('#academic-section').addClass('hidden');
                $('#experience-section').removeClass('hidden');
            });

            $('#academic-back').click(function () {
              //  console.log('test academic data ===',academicData); 
                $('#academic-section').addClass('hidden');
                $('#skills-section').removeClass('hidden');
            });

            $('#experience-back').click(function () {
             //   console.log('test academic data ===',academicData); 
                $('#experience-section').addClass('hidden');
                $('#academic-section').removeClass('hidden');
            });

            // // Add academic entry
            // $('#add-academic').click(function () {
            // const newEntry = $('.academic-entry').first().clone();
            // newEntry.find('input').val('');
            // $('#academic-fields').append(newEntry);
            // });

            // // Remove academic entry
            // $(document).on('click', '.remove-academic', function () {
            // if ($('.academic-entry').length > 1) {
            //     $(this).closest('.academic-entry').remove();
            // }
            // });

            // // ✅ Experience section starts here

            // // Add experience entry
            // $('#add-experience').click(function () {
            // const newEntry = $('.experience-entry').first().clone();
            // newEntry.find('input').val('');
            // $('#experience-fields').append(newEntry);
            // });

            // // Remove experience entry
            // $(document).on('click', '.remove-experience', function () {
            // if ($('.experience-entry').length > 1) {
            //     $(this).closest('.experience-entry').remove();
            // }
            // });
        });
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

  
//   $(document).ready(function () {
//     // Toggle dropdown
//     $('#classToggle').click(function () {
//       $('#classDropdown').toggle();
//     });

//     // Update label when checkbox changes
//     $('.class-option').change(function () {
//       let selected = [];
//       $('.class-option:checked').each(function () {
//         selected.push($(this).val());
//       });

//       if (selected.length > 0) {
//         $('#classLabel').text(selected.join(', '));
//       } else {
//         $('#classLabel').text('Select Classes');
//       }
//     });

//     // Close dropdown if clicked outside
//     $(document).click(function (e) {
//       if (!$(e.target).closest('#classToggle, #classDropdown').length) {
//         $('#classDropdown').hide();
//       }
//     });
//   });

  $(document).ready(function () {
  // Toggle Subjects dropdown
  $('#subjectToggle').click(function () {
    $('#subjectDropdown').toggle();
  });

  // Update subject label
  $('.subject-option').change(function () {
    let selectedSubjects = [];

    $('.subject-option:checked').each(function () {
      selectedSubjects.push($(this).val());
    });

    if (selectedSubjects.length > 0) {
      $('#subjectLabel').text(selectedSubjects.join(', '));
    } else {
      $('#subjectLabel').text('Select Subjects');
    }
  });

  // Close subject dropdown if clicked outside
  $(document).click(function (e) {
    if (!$(e.target).closest('#subjectToggle, #subjectDropdown').length) {
      $('#subjectDropdown').hide();
    }
  });
});

// $(document).ready(function(){
//       let skills = [];

//       // Add skill
//       $('#addSkill').click(function(){
//         const skill = $('#skillInput').val().trim();
//         if(skill && !skills.includes(skill)){
//           skills.push(skill);
//           renderSkills();
//           $('#skillInput').val("");
//         }
//       });

//       // Remove skill when cross is clicked
//       $(document).on('click', '.remove-skill', function(){
//         const skillToRemove = $(this).data('skill');
//         skills = skills.filter(s => s !== skillToRemove);
//         renderSkills();
//       });

//       // Render skills list
//       function renderSkills(){
//         $('#skillsList').empty();
//         skills.forEach(skill => {
//           $('#skillsList').append(`
//             <div class="bg-gray-200 px-3 py-1 rounded-lg flex items-center gap-2">
//               <span>${skill}</span>
//               <button class="remove-skill text-red-500 hover:text-red-700 font-bold" data-skill="${skill}">×</button>
//             </div>
//           `);
//         });
//        // console.log("Skills Array:", skills);
//       }
//     });

// trial based
// $(document).ready(function(){
//    // console.log(" jQuery ready, debug code running...");

//     let skills = [];

//     // ---------------- SKILLS ----------------
//     $('#addSkill').click(function(e){
//         e.preventDefault();
//         const skill = $('#skillInput').val().trim();
//         if(skill && !skills.includes(skill)){
//             skills.push(skill);
//             renderSkills();
//             $('#skillInput').val("");
//         }
//     });

//     $(document).on('click', '.remove-skill', function(e){
//         e.preventDefault();
//         const skillToRemove = $(this).data('skill');
//         skills = skills.filter(s => s !== skillToRemove);
//         renderSkills();
//     });

//     function renderSkills(){
//         $('#skillsList').empty();
//         $('#skillsHiddenInputs').remove(); // remove old hidden inputs
//         let hiddenInputs = $('<div id="skillsHiddenInputs"></div>');

//         skills.forEach(skill => {
//             $('#skillsList').append(`
//                 <div class="bg-gray-200 px-3 py-1 rounded-lg flex items-center gap-2">
//                   <span>${skill}</span>
//                   <button class="remove-skill text-red-500 hover:text-red-700 font-bold" data-skill="${skill}">×</button>
//                 </div>
//             `);
//             hiddenInputs.append(`<input type="hidden" name="skills[]" value="${skill}">`);
//         });

//         $('form').append(hiddenInputs);
//     }

//     // ---------------- ACADEMIC ----------------
//     $('#add-academic').click(function(e){
//         e.preventDefault();
//         const newEntry = $('.academic-entry').first().clone();
//         newEntry.find('input').val('');
//         $('#academic-fields').append(newEntry);
//     });

//     $(document).on('click', '.remove-academic', function(e){
//         e.preventDefault();
//         if ($('.academic-entry').length > 1) {
//             $(this).closest('.academic-entry').remove();
//         }
//     });

//     // ---------------- EXPERIENCE ----------------
//     $('#add-experience').click(function(e){
//         e.preventDefault();
//         const newEntry = $('.experience-entry').first().clone();
//         newEntry.find('input').val('');
//         $('#experience-fields').append(newEntry);
//     });

//     $(document).on('click', '.remove-experience', function(e){
//         e.preventDefault();
//         if ($('.experience-entry').length > 1) {
//             $(this).closest('.experience-entry').remove();
//         }
//     });

//     // // ---------------- FORM DEBUG ----------------
//     // $("form").on("submit", function(e){
//     //     let formData = new FormData(this);
//     //     console.log("🔎 Data being sent to Laravel:");
//     //     for (let [key, value] of formData.entries()) {
//     //         console.log(key, value);
//     //     }

//     //     // Keep this during debugging to stop saving:
//     //     // e.preventDefault();
//     // });
// });





//     // for progress status bar
//     $(document).ready(function () {
//     let currentStep = 1;

//     function updateStep(step) {
//         $("#step-" + step)
//             .removeClass("bg-gray-200 border-gray-400 text-gray-600")
//             .addClass("bg-blue-500 border-green-500 text-white");
//     }

//     // Personal → Skills
//     $("#intro-next").click(function () {
//         updateStep(currentStep);
//         currentStep++;
//     });

//     // Skills → Academic
//     $("#skills-next").click(function () {
//         updateStep(currentStep);
//         currentStep++;
//     });

//     // Academic → Final
//     $("#academic-next").click(function () {
//         updateStep(currentStep);
//         currentStep++;
//     });

//     // Final Submit (optional)
//     $("#final-submit").click(function () {
//         updateStep(currentStep);
//     });
// });

$(document).ready(function(){

let currentStep = 1;

function updateProgress(step){
    for(let i=1;i<=4;i++){
        $("#step-"+i).removeClass("bg-blue-500 border-green-500 text-white")
                      .addClass("bg-gray-200 border-gray-400 text-gray-600");
    }
    $("#step-"+step).removeClass("bg-gray-200 border-gray-400 text-gray-600")
                    .addClass("bg-blue-500 border-green-500 text-white");
}

function showSection(section){
    $('#intro-section, #skills-section, #academic-section, #experience-section').addClass('hidden');
    $(section).removeClass('hidden');
}

// Navigation
$('#intro-next').click(function(){currentStep=2; updateProgress(currentStep); showSection('#skills-section');});
$('#skills-back').click(function(){currentStep=1; updateProgress(currentStep); showSection('#intro-section');});
$('#skills-next').click(function(){currentStep=3; updateProgress(currentStep); showSection('#academic-section');});
$('#academic-back').click(function(){currentStep=2; updateProgress(currentStep); showSection('#skills-section');});
$('#academic-next').click(function(){currentStep=4; updateProgress(currentStep); showSection('#experience-section');});
$('#experience-back').click(function(){currentStep=3; updateProgress(currentStep); showSection('#academic-section');});

// ---------------- SKILLS ----------------
let skills = [];
function updateSkillsHidden(){ $('#skillsHidden').val(skills.join(',')); }

// $('#addSkill').click(function(){ (25 oct changed)
//   e.preventDefault(); // 🔹 prevent page reload
//     const val = $('#skillInput').val().trim();
//     if(val && !skills.includes(val)){
//         skills.push(val);
//         renderSkills();
//         $('#skillInput').val('');
//     }
// });
$('#addSkill').click(function(e){
  e.preventDefault(); // 🔹 prevent page reload
  const val = $('#skillInput').val().trim();
  if (!val) return;
  if (!skills.includes(val)) {
    skills.push(val);
    renderSkills();
    updateSkillsHidden();
    $('#skillInput').val('');
  }
});


function renderSkills(){
    $('#skillsList').empty();
    skills.forEach(skill=>{
        $('#skillsList').append(`<div class="bg-gray-200 px-3 py-1 rounded flex items-center gap-2">
            <span>${skill}</span>
            <button type="button" class="remove-skill text-red-500 font-bold" data-skill="${skill}">×</button>
        </div>`);
    });
    updateSkillsHidden();
}


$(document).on('click','.remove-skill',function(e){
    e.preventDefault();
    const val = $(this).data('skill');
    skills = skills.filter(s=>s!==val);
    renderSkills();
    updateSkillsHidden(); 
});

// temporary for skill not store debug
$('form').on('submit', function (e) {
  console.log('Skills being sent:', $('#skillsHidden').val());
});

// ---------------- ACADEMIC ----------------
function updateAcademicHidden(){
    let rows = [];
    $('.academic-entry').each(function(){
        let degree = $(this).find('.degreeInput').val();
        let from = $(this).find('.fromInput').val();
        let to = $(this).find('.toInput').val();
        let subjects = $(this).find('.subjectsInput').val();
        let institution = $(this).find('.institutionInput').val();
        let grade = $(this).find('.gradeInput').val();
        if(degree || from || to || subjects || institution || grade){
            rows.push([degree,from,to,subjects,institution,grade].join('|'));
        }
    });
    $('#academicHidden').val(rows.join(';'));
}

$('#add-academic').click(function(){
    let clone = $('.academic-entry').first().clone();
    clone.find('input').val('');
    $('#academic-fields').append(clone);
});

$(document).on('click','.remove-academic',function(){
    if($('.academic-entry').length>1) $(this).closest('.academic-entry').remove();
    updateAcademicHidden();
});

$(document).on('input','.academic-entry input',updateAcademicHidden);

// ---------------- EXPERIENCE ----------------
function updateExperienceHidden(){
    let rows = [];
    $('.experience-entry').each(function(){
        let org = $(this).find('.orgInput').val();
        let title = $(this).find('.titleInput').val();
        let from = $(this).find('.expFromInput').val();
        let to = $(this).find('.expToInput').val();
        rows.push([org,title,from,to].join('|'));
    });
    $('#experienceHidden').val(rows.join(';'));
}

$('#add-experience').click(function(){
    let clone = $('.experience-entry').first().clone();
    clone.find('input').val('');
    $('#experience-fields').append(clone);
});

$(document).on('click','.remove-experience',function(){
    if($('.experience-entry').length>1) $(this).closest('.experience-entry').remove();
    updateExperienceHidden();
});
$(document).on('input','.experience-entry input',updateExperienceHidden);


// ---------------- FORM SUBMIT ----------------
// $('#teachers_form').submit(function(){ (temprary 28 Oct)
//     updateSkillsHidden();
//     updateAcademicHidden();
//     updateExperienceHidden();
// });
$('#teachers_form').on('submit', function(e){
  updateSkillsHidden(); // 🔹 make sure skillsHidden is updated
  console.log('🧩 Skills at submit:', $('#skillsHidden').val());
});

});

// // Debug log before final submit
// $('#teachers_form').on('submit', function(e) {
//   //  e.preventDefault(); // 🚫 stop actual submit for testing

//     // collect all form values
//     let formData = new FormData(this);

//     console.log("🔎 Data being sent to Laravel (teacherForm):");
//     for (let [key, value] of formData.entries()) {
//         console.log(key, value);
//     }

//     // If you want to really send after testing, remove e.preventDefault()
//     // OR manually trigger:
//     // this.submit();
// });


    </script>
</body>
</html>
