<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Teacher</title>
  <style>
    /* Hide inactive sections fully */
    #skills-section.hidden,
    #academic-section.hidden,
    #intro-section.hidden,
    #experience-section.hidden {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        height: 0 !important;
        overflow: hidden !important;
        position: absolute !important;
        top: -9999px !important;
        pointer-events: none !important;
    }
  
    /* Make sure active section is visible & clickable */
    #intro-section,
    #skills-section,
    #academic-section,
    #experience-section {
        position: relative;
        z-index: 1;
    }
  
    /* Ensure button is clickable */
    #submitBtn {
        pointer-events: auto !important;
        position: relative;
        z-index: 999999 !important;
    }
  
    /* Safety — prevent dropdowns from trapping z-index */
    #subjectDropdown {
        z-index: 50 !important;
    }
  </style>
  
  
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded shadow relative z-[9999]">
    <form id="teachers_form" name="teachers_form" action="{{ route('teacher-detail.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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

        <!-- Hidden Inputs for JS Arrays -->
        {{-- <input type="hidden" id="skillsHidden" name="skillsHidden" value="{{ implode(',', $teacher->skills ?? []) }}"> --}}
        <input type="hidden" id="skillsHidden" name="skills" value="{{ implode(',', $teacher->skills ?? []) }}">
        <input type="hidden" id="academicHidden" name="academic" value="{{ old('academicHidden', $teacher->academic_hidden ?? '') }}">
        <input type="hidden" id="experienceHidden" name="experience" value="{{ old('experienceHidden', $teacher->experience_hidden ?? '') }}">

        <!-- INTRO SECTION -->
        <div id="intro-section" class="block">
          <h2 class="text-2xl text-center font-bold text-blue-700 mb-4">Personal Details</h2>

          <!-- Profile Image -->
          <div class="flex justify-center mb-6">
            <label for="profileImage" class="relative w-52 h-52 border-2 border-dashed border-gray-400 rounded-full flex items-center justify-center cursor-pointer overflow-hidden group">
              <div id="defaultIcon" class="{{ $teacher->profile_image ? 'hidden' : 'block' }} text-center z-10 pointer-events-none">
                <div class="text-4xl text-gray-400 mb-1">+</div>
                <div class="text-gray-500 font-medium">Upload Image</div>
              </div>
              <input type="file" name="profile_image" id="profileImage" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20">
              @if($teacher->profile_image)
                  <img id="previewImage" src="{{ asset('storage/'.$teacher->profile_image) }}" class="absolute w-full h-full object-cover rounded-full" />
              @else
                  <img id="previewImage" class="absolute w-full h-full object-cover rounded-full hidden" />
              @endif
            </label>
          </div>

          <!-- Personal Fields -->
          <div class="mb-4">
              <label class="block font-medium">First Name</label>
              <input id="firstName" name="first_name" type="text" class="w-full border p-2 rounded" value="{{ old('first_name', $teacher->first_name) }}" required>
          </div>
          <div class="mb-4">
              <label class="block font-medium">Last Name</label>
              <input id="lastName" name="last_name" type="text" class="w-full border p-2 rounded" value="{{ old('last_name', $teacher->last_name) }}" required>
          </div>
          <div class="mb-4">
              <label class="block font-medium">Date of Birth</label>
              {{-- <input id="dob" name="dob" type="date" class="w-full border p-2 rounded" value="{{ old('dob', $teacher->dob) }}" required> --}}
              <input id="dob" name="dob" type="date" class="w-full border p-2 rounded"  value="{{ old('dob', \Carbon\Carbon::parse($teacher->dob)->format('Y-m-d')) }}" required> 
          </div>
          <div class="mb-4">
              <label class="block font-medium">CNIC</label>
              <input id="cnic" name="cnic" type="text" class="w-full border p-2 rounded" value="{{ old('cnic', $teacher->cnic) }}">
          </div>
          <div class="mb-4">
              <label class="block font-medium">Email</label>
              <input id="email" name="email" type="email" class="w-full border p-2 rounded" value="{{ old('email', $teacher->email) }}">
          </div>
          <div class="mb-4">
              <label class="block font-medium">Gender</label>
              <select id="gender" name="gender" class="w-full border p-2 rounded" required>
                  <option value="">Select</option>
                  <option value="Male" {{ $teacher->gender=='Male' ? 'selected' : '' }}>Male</option>
                  <option value="Female" {{ $teacher->gender=='Female' ? 'selected' : '' }}>Female</option>
                  <option value="Other" {{ $teacher->gender=='Other' ? 'selected' : '' }}>Other</option>
              </select>
          </div>
          <div class="mb-6 relative">
            <label id="subjectsYouCanTeach" class="block text-gray-700 font-semibold mb-2">Subjects You Can Teach</label>
        
            <!-- Trigger Button -->
            <button id="subjectToggle" type="button" class="w-full border px-4 py-2 rounded bg-white text-left">
                <span id="subjectLabel">
                    {{ implode(', ', $teacher->subjects_you_can_teach ?? []) ?: 'Select Subjects' }}
                </span>
            </button>
        
            <!-- Dropdown -->
            <div id="subjectDropdown" class="absolute bg-white border rounded mt-2 w-full shadow hidden">
                @php $teacherSubjects = $teacher->subjects_you_can_teach ?? []; @endphp
                <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="Math" {{ in_array('Math', $teacherSubjects) ? 'checked' : '' }}>Math</label>
                <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="English" {{ in_array('English', $teacherSubjects) ? 'checked' : '' }}>English</label>
                <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="Science" {{ in_array('Science', $teacherSubjects) ? 'checked' : '' }}>Science</label>
                <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="Physics" {{ in_array('Physics', $teacherSubjects) ? 'checked' : '' }}>Physics</label>
                <label class="block"><input type="checkbox" name="subjects_you_can_teach[]" class="subject-option mr-2" value="Chemistry" {{ in_array('Chemistry', $teacherSubjects) ? 'checked' : '' }}>Chemistry</label>
            </div>
        </div>
          <div class="mb-4">
              <label class="block font-medium">Available From</label>
              {{-- <input type="date" id="available_from" name="available_from" class="w-full border p-2 rounded" value="{{ old('available_from', $teacher->available_from) }}"> --}}
              <input type="date" id="available_from" name="available_from" class="w-full border p-2 rounded"
    value="{{ old('available_from', \Carbon\Carbon::parse($teacher->available_from)->format('Y-m-d')) }}">
          </div>

          <div class="flex justify-between mt-6">
              <button type="button" id="intro-next" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
              <a href="/sss" class="block"><button type="button" class="bg-gray-500 text-white px-4 py-2 rounded">Back</button></a>
          </div>
        </div>
        
        

        <!-- SKILLS SECTION -->
        <div id="skills-section" class="hidden">
            <h2 class="text-2xl font-bold text-blue-700 text-center mb-4">Skills</h2>

            <div id="skills-field">
                <div class="flex gap-2">
                    <input id="skillInput" type="text" placeholder="Enter skill" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" />
                    <button type="button" id="addSkill" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">+</button>

                </div>
                <div id="skillsList" class="mt-4 flex flex-wrap gap-2">
                    @if(!empty($teacher->skills))
                        @foreach($teacher->skills as $skill)
                        <div class="bg-gray-200 px-3 py-1 rounded flex items-center gap-2">
                            <span>{{ $skill }}</span>
                            <button type="button" class="remove-skill text-red-500 font-bold" data-skill="{{ $skill }}">×</button>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="flex justify-between mt-6">
                <button type="button" id="skills-back" class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>
                <button type="button" id="skills-next" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
            </div>
        </div>

        <!-- ACADEMIC SECTION -->
        <div id="academic-section" class="hidden">
            <h2 class="text-2xl font-bold text-blue-700 text-center mb-4">Academic Details</h2>
            <div id="academic-fields">
                @if(!empty($teacher->qualifications))
                    @foreach($teacher->qualifications as $qualification)
                    <div class="academic-entry border p-4 mb-4 rounded relative">
                        <button type="button" class="remove-academic absolute top-2 right-2 text-red-500 text-xl">−</button>
                        <div class="mb-4">
                            <label class="block font-medium">Degree</label>
                            <select name="degree_id[]" class="w-full border p-2 rounded degreeInput">
                                <option value="">-- Select Degree --</option>
                                @foreach($degrees as $degree)
                                    <option value="{{ $degree->id }}" {{ $qualification->degree_id == $degree->id ? 'selected' : '' }}>{{ $degree->degrees }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4 flex space-x-4">
                            <div class="w-1/2">
                                <label class="block font-medium">From</label>
                                {{-- <input type="date" name="academic_from_dates[]" class="w-full border p-2 rounded fromInput" value="{{ $qualification->academic_from_dates }}"> --}}
                                <input type="date" name="academic_from_dates[]" class="w-full border p-2 rounded fromInput" value="{{ $qualification->academic_from_dates }}">
                            </div>
                            <div class="w-1/2">
                                <label class="block font-medium">To</label>
                                <input type="date" name="academic_to_dates[]" class="w-full border p-2 rounded toInput" value="{{ $qualification->academic_to_dates }}">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium">Subjects</label>
                            <input type="text" name="major_subjects[]" class="w-full border p-2 rounded subjectsInput" value="{{ $qualification->subjects }}">
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium">Institution Name</label>
                            <input type="text" name="institutions[]" class="w-full border p-2 rounded institutionInput" value="{{ $qualification->institutions }}">
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium">Grade Achieved</label>
                            <input type="text" name="grades[]" class="w-1/2 border p-2 rounded gradeInput" value="{{ $qualification->grades }}">
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            <button type="button" id="add-academic" class="bg-green-500 text-white px-3 py-1 rounded mb-4">+ Add More</button>
            <div class="flex justify-between mt-6">
                <button type="button" id="academic-back" class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>
                <button type="button" id="academic-next" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
            </div>
        </div>

      <!-- EXPERIENCE SECTION -->
      <div id="experience-section" class="hidden relative z-50">

    <h2 class="text-2xl font-bold text-blue-700 text-center mb-4">Experience Details</h2>

    <div id="experience-fields" class="space-y-4">
        @if($teacher->experiences->isNotEmpty())
            @foreach($teacher->experiences as $experience)
            <div class="experience-entry border p-4 rounded relative">
                <button type="button" class="remove-experience absolute top-2 right-2 text-red-500 text-xl">−</button>

                <div class="mb-4">
                    <label class="block font-medium">Organization</label>
                    <input type="text" name="organizations[]" class="w-full border p-2 rounded orgInput" value="{{ $experience->organizations }}">
                </div>
                <div class="mb-4">
                    <label class="block font-medium">Title</label>
                    <input type="text" name="titles[]" class="w-full border p-2 rounded titleInput" value="{{ $experience->titles }}">
                </div>
                <div class="mb-4 flex gap-2">
                    <div class="flex-1">
                        <label class="block font-medium">From</label>
                        <input type="date" name="experience_from_dates[]" class="w-full border p-2 rounded expFromInput" value="{{ $experience->experience_from_dates }}">
                    </div>
                    <div class="flex-1">
                        <label class="block font-medium">To</label>
                        <input type="date" name="experience_to_dates[]" class="w-full border p-2 rounded expToInput" value="{{ $experience->experience_to_dates }}">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block font-medium">Certificates</label>
                    <input type="file" name="certificates[]" class="w-full border p-2 rounded certificateInput">
                    @if($experience->certificates)
                        <p class="text-sm text-gray-600">Existing: {{ $experience->certificates }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        @endif
    </div>

    <button type="button" id="add-experience" class="bg-green-500 text-white px-3 py-1 rounded mb-4">+ Add More</button>

    <div class="flex justify-between mt-6 relative z-[99999]">
        <button type="button" id="experience-back" class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>
        <button  type="submit" id="submitBtn"  class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow relative z-[999999]">
        Update
        </button>

    </div>

</div>

    </form>
  </div>

  {{-- <script>
    $(document).ready(function(){
//    $(function () {

/* ===================== PROGRESS BAR + NAV ===================== */
let currentStep = 1;

function updateProgress(step){
  for (let i = 1; i <= 4; i++) {
    $('#step-'+i)
      .toggleClass('bg-blue-500 border-green-500 text-white', i === step)
      .toggleClass('bg-gray-200 border-gray-400 text-gray-600', i !== step);
  }
}

function showSection(id){
  $('#intro-section, #skills-section, #academic-section, #experience-section').addClass('hidden');
  $(id).removeClass('hidden');
}

function go(step, sectionId){
  currentStep = step;
  updateProgress(step);
  showSection(sectionId);
}

// Initialize
const visible = $('#intro-section:visible, #skills-section:visible, #academic-section:visible, #experience-section:visible').first();
if (visible.length) {
  const order = ['intro-section','skills-section','academic-section','experience-section'];
  currentStep = order.indexOf(visible.attr('id')) + 1 || 1;
}
updateProgress(currentStep);

// Nav buttons
$('#intro-next').click(() => go(2, '#skills-section'));
$('#skills-back').click(() => go(1, '#intro-section'));
$('#skills-next').click(() => go(3, '#academic-section'));
$('#academic-back').click(() => go(2, '#skills-section'));
$('#academic-next').click(() => go(4, '#experience-section'));
$('#experience-back').click(() => go(3, '#academic-section'));

/* ===================== SUBJECTS DROPDOWN ===================== */
$('#subjectToggle').click(function () {
  $('#subjectDropdown').toggle();
});

$(document).on('change', '.subject-option', function () {
  const selected = $('.subject-option:checked').map(function(){ return $(this).val(); }).get();
  $('#subjectLabel').text(selected.length ? selected.join(', ') : 'Select Subjects');
});

$(document).on('click', function (e) {
  if (!$(e.target).closest('#subjectToggle, #subjectDropdown').length) {
    $('#subjectDropdown').hide();
  }
});

/* ===================== PROFILE IMAGE PREVIEW ===================== */
$('#profileImage').change(function () {
  const file = this.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function(e){
      $('#previewImage').attr('src', e.target.result).removeClass('hidden');
      $('#defaultIcon').addClass('hidden');
    }
    reader.readAsDataURL(file);
  }
});

/* ===================== SKILLS ===================== */
// function updateSkillsHidden(){ (24 oct0
//   const skills = $('#skillsList .remove-skill').map(function(){ return $(this).data('skill'); }).get();
//   $('#skillsHidden').val(skills.join(','));
// }
function updateSkillsHidden(){
  const skills = $('#skillsList span').map(function(){ return $(this).text().trim(); }).get();
  $('#skillsHidden').val(skills.join(','));
}


function renderSkillChip(skill){
  return `<div class="bg-gray-200 px-3 py-1 rounded flex items-center gap-2">
            <span>${skill}</span>
            <button type="button" class="remove-skill text-red-500 font-bold" data-skill="${skill}">×</button>
          </div>`;
}

$('#addSkill').click(function(){
    
  const val = $('#skillInput').val().trim();
  if (!val) return;
  const existing = $('#skillsList .remove-skill').map(function(){return $(this).data('skill');}).get();
  if (existing.includes(val)) return;
  $('#skillsList').append(renderSkillChip(val));
  $('#skillInput').val('');
  updateSkillsHidden();
});

$(document).on('click', '.remove-skill', function(){
  $(this).closest('div').remove();
  updateSkillsHidden();
});

updateSkillsHidden();

/* ===================== ACADEMIC ===================== */
function updateAcademicHidden(){
  const rows = [];
  $('.academic-entry').each(function(){
    const degree      = $(this).find('.degreeInput').val();
    const from        = $(this).find('.fromInput').val();
    const to          = $(this).find('.toInput').val();
    const subjects    = $(this).find('.subjectsInput').val();
    const institution = $(this).find('.institutionInput').val();
    const grade       = $(this).find('.gradeInput').val();
    if (degree || from || to || subjects || institution || grade) {
      rows.push([degree,from,to,subjects,institution,grade].join('|'));
    }
  });
  $('#academicHidden').val(rows.join(';'));
}

$('#add-academic').click(function(){
  const clone = $('.academic-entry').first().clone();
  clone.find('input, select').val('');
  clone.find('.remove-academic').show();
  $('#academic-fields').append(clone);
  clone.find('input, select').on('input change', updateAcademicHidden);
  clone.find('.remove-academic').click(function(){
    if ($('.academic-entry').length > 1){
      $(this).closest('.academic-entry').remove();
      updateAcademicHidden();
    }
  });
});

$(document).on('input change', '.academic-entry input, .academic-entry select', updateAcademicHidden);
updateAcademicHidden();

/* ===================== EXPERIENCE ===================== */
function updateExperienceHidden(){
  const rows = [];
  $('.experience-entry').each(function(){
    const org   = $(this).find('.orgInput').val();
    const title = $(this).find('.titleInput').val();
    const from  = $(this).find('.expFromInput').val();
    const to    = $(this).find('.expToInput').val();
    if (org || title || from || to){
      rows.push([org,title,from,to].join('|'));
    }
  });
  $('#experienceHidden').val(rows.join(';'));
}

$('#add-experience').click(function(){
  const clone = $('.experience-entry').first().clone();
  clone.find('input[type="text"], input[type="date"], input[type="file"]').val('');
  clone.find('.remove-experience').show();
  $('#experience-fields').append(clone);
  clone.find('input, select').on('input change', updateExperienceHidden);
  clone.find('.remove-experience').click(function(){
    if ($('.experience-entry').length > 1){
      $(this).closest('.experience-entry').remove();
      updateExperienceHidden();
    }
  });
});

$(document).on('input change', '.experience-entry input[type="text"], .experience-entry input[type="date"]', updateExperienceHidden);
updateExperienceHidden();



/* ===================== FORM SUBMIT ===================== */

$('#submitBtn').on('click', function () {
  updateSkillsHidden();          // creates string "HTML,CSS"
  updateAcademicHidden();
  updateExperienceHidden();
  const form = $('#teachers_form')[0];
  if (form) form.noValidate = true; // optional, avoids browser blocking for hidden required fields
});

$('#teachers_form').submit(function(){
  console.log('Form submitting now...'); // should appear in console
  updateSkillsHidden();
  updateAcademicHidden();
  updateExperienceHidden();
});

});

    </script> --}}
    <script>
        $(document).ready(function () {
          console.log('[DEBUG] teacher-form script loaded');
        
          /* ===================== PROGRESS BAR + NAV ===================== */
          let currentStep = 1;
        
          function updateProgress(step) {
            for (let i = 1; i <= 4; i++) {
              $('#step-' + i)
                .toggleClass('bg-blue-500 border-green-500 text-white', i === step)
                .toggleClass('bg-gray-200 border-gray-400 text-gray-600', i !== step);
            }
          }
        
          function showSection(id) {
            $('#intro-section, #skills-section, #academic-section, #experience-section')
              .addClass('hidden')
              .css('display', 'none');
            $(id).removeClass('hidden').css({
              display: 'block',
              'pointer-events': 'auto',
              'z-index': 10
            });
          }
        
          function go(step, sectionId) {
            currentStep = step;
            updateProgress(step);
            showSection(sectionId);
          }
        
          const visible = $('#intro-section:visible, #skills-section:visible, #academic-section:visible, #experience-section:visible').first();
          if (visible.length) {
            const order = ['intro-section', 'skills-section', 'academic-section', 'experience-section'];
            currentStep = order.indexOf(visible.attr('id')) + 1 || 1;
          }
          updateProgress(currentStep);
        
          // Nav buttons
          $('#intro-next').click(() => go(2, '#skills-section'));
          $('#skills-back').click(() => go(1, '#intro-section'));
          $('#skills-next').click(() => go(3, '#academic-section'));
          $('#academic-back').click(() => go(2, '#skills-section'));
          $('#academic-next').click(() => go(4, '#experience-section'));
          $('#experience-back').click(() => go(3, '#academic-section'));
        
          /* ===================== SUBJECTS DROPDOWN ===================== */
          $('#subjectToggle').click(function () {
            $('#subjectDropdown').toggle();
          });
        
          $(document).on('change', '.subject-option', function () {
            const selected = $('.subject-option:checked').map(function () { return $(this).val(); }).get();
            $('#subjectLabel').text(selected.length ? selected.join(', ') : 'Select Subjects');
          });
        
          $(document).on('click', function (e) {
            if (!$(e.target).closest('#subjectToggle, #subjectDropdown').length) {
              $('#subjectDropdown').hide();
            }
          });
        
          /* ===================== PROFILE IMAGE PREVIEW ===================== */
          $('#profileImage').change(function () {
            const file = this.files[0];
            if (file) {
              const reader = new FileReader();
              reader.onload = function (e) {
                $('#previewImage').attr('src', e.target.result).removeClass('hidden');
                $('#defaultIcon').addClass('hidden');
              };
              reader.readAsDataURL(file);
            }
          });
        
          /* ===================== SKILLS ===================== */
          function updateSkillsHidden() {
            const skills = $('#skillsList span').map(function () { return $(this).text().trim(); }).get();
            $('#skillsHidden').val(skills.join(','));
          }
        
          function renderSkillChip(skill) {
            return `<div class="bg-gray-200 px-3 py-1 rounded flex items-center gap-2">
                      <span>${skill}</span>
                      <button type="button" class="remove-skill text-red-500 font-bold" data-skill="${skill}">×</button>
                    </div>`;
          }
        
          $('#addSkill').click(function () {
            const val = $('#skillInput').val().trim();
            if (!val) return;
            const existing = $('#skillsList .remove-skill').map(function () { return $(this).data('skill'); }).get();
            if (existing.includes(val)) return;
            $('#skillsList').append(renderSkillChip(val));
            $('#skillInput').val('');
            updateSkillsHidden();
          });
        
          $(document).on('click', '.remove-skill', function () {
            $(this).closest('div').remove();
            updateSkillsHidden();
          });
        
          updateSkillsHidden();
        
          /* ===================== ACADEMIC ===================== */
          function updateAcademicHidden() {
            const rows = [];
            $('.academic-entry').each(function () {
              const degree = $(this).find('.degreeInput').val();
              const from = $(this).find('.fromInput').val();
              const to = $(this).find('.toInput').val();
              const subjects = $(this).find('.subjectsInput').val();
              const institution = $(this).find('.institutionInput').val();
              const grade = $(this).find('.gradeInput').val();
              if (degree || from || to || subjects || institution || grade) {
                rows.push([degree, from, to, subjects, institution, grade].join('|'));
              }
            });
            $('#academicHidden').val(rows.join(';'));
          }
        
          // ✅ Fixed: delegated click + cleaned clone logic
          $(document).on('click', '#add-academic', function (e) {
            e.preventDefault();
            console.log('[DEBUG] + Add More clicked');
        
            const clone = $('.academic-entry').first().clone();
            clone.find('input, select').val('');
            clone.find('.remove-academic').show();
            $('#academic-fields').append(clone);
        
            clone.find('input, select').off('input change').on('input change', updateAcademicHidden);
            clone.find('.remove-academic').off('click').on('click', function () {
              if ($('.academic-entry').length > 1) {
                $(this).closest('.academic-entry').remove();
                updateAcademicHidden();
              }
            });
          });
        
          $(document).on('input change', '.academic-entry input, .academic-entry select', updateAcademicHidden);
          updateAcademicHidden();
        
          /* ===================== EXPERIENCE ===================== */
          function updateExperienceHidden() {
            const rows = [];
            $('.experience-entry').each(function () {
              const org = $(this).find('.orgInput').val();
              const title = $(this).find('.titleInput').val();
              const from = $(this).find('.expFromInput').val();
              const to = $(this).find('.expToInput').val();
              if (org || title || from || to) {
                rows.push([org, title, from, to].join('|'));
              }
            });
            $('#experienceHidden').val(rows.join(';'));
          }
        
          $(document).on('click', '#add-experience', function (e) {
            e.preventDefault();
            const clone = $('.experience-entry').first().clone();
            clone.find('input[type="text"], input[type="date"], input[type="file"]').val('');
            clone.find('.remove-experience').show();
            $('#experience-fields').append(clone);
        
            clone.find('input, select').off('input change').on('input change', updateExperienceHidden);
            clone.find('.remove-experience').off('click').on('click', function () {
              if ($('.experience-entry').length > 1) {
                $(this).closest('.experience-entry').remove();
                updateExperienceHidden();
              }
            });
          });
        
          $(document).on('input change', '.experience-entry input[type="text"], .experience-entry input[type="date"]', updateExperienceHidden);
          updateExperienceHidden();
        
          /* ===================== FORM SUBMIT ===================== */
          $('#submitBtn').on('click', function () {
            updateSkillsHidden();
            updateAcademicHidden();
            updateExperienceHidden();
            const form = $('#teachers_form')[0];
            if (form) form.noValidate = true;
          });
        
          $('#teachers_form').submit(function () {
            console.log('Form submitting now...');
            updateSkillsHidden();
            updateAcademicHidden();
            updateExperienceHidden();
          });
        });
        </script>
         
    
    
</body>
</html>
