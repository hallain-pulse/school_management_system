<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Teacher Details</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">
{{-- <div class="max-w-3xl mx-auto bg-white p-8 rounded shadow">

    <!-- Progress Bar -->
    <div class="flex items-center justify-center mb-8">
        <div class="flex items-center">
            <div id="step-1" class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-gray-400 bg-blue-500 text-white font-bold">1</div>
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
    </div> --}}

    <div class="max-w-3xl mx-auto bg-white p-8 rounded shadow">

        <h2 class="text-2xl font-bold text-blue-700 mb-4">Personal Details</h2>
        <div class="mb-2"><strong>First Name:</strong> {{ $teacher->first_name }}</div>
        <div class="mb-2"><strong>Last Name:</strong> {{ $teacher->last_name }}</div>
        <div class="mb-2"><strong>Email:</strong> {{ $teacher->email }}</div>
        <div class="mb-2"><strong>Gender:</strong> {{ $teacher->gender }}</div>
         {{-- Subjects --}}
         {{-- <div class="mb-6">
            <h2 class="text-xl font-semibold text-purple-600 mb-2">Subjects You Can Teach</h2>
            @if($subjects && count($subjects) > 0)
                <ul class="list-disc list-inside">
                    @foreach($subjects as $subject)
                        <li>{{ $subject }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-400 italic">No subjects specified</p>
            @endif
        </div> --}}

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-purple-600 mb-2">Subjects You Can Teach</h2>
            @if(!empty($teacher->subjects_you_can_teach))
                @php
                    $subjects = is_array($teacher->subjects_you_can_teach)
                        ? $teacher->subjects_you_can_teach
                        : explode(',', $teacher->subjects_you_can_teach);
                @endphp
        
                <ul class="list-disc list-inside">
                    @foreach($subjects as $subject)
                        <li>{{ trim($subject) }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-400 italic">No subjects specified</p>
            @endif
        </div>
        
        <div class="mb-2"><strong>Available From:</strong> {{ $teacher->available_from }}</div>
    
        {{-- Profile Image --}}
        @if($teacher->profile_image)
            <img src="{{ asset('storage/' . $teacher->profile_image) }}" class="w-48 h-48 rounded-full mb-4" />
        @endif
    
        {{-- Skills --}}
        {{-- <div class="mb-6">
            <h2 class="text-xl font-semibold text-purple-600 mb-2">Skills</h2>
            @if($skills && count($skills) > 0)
                <ul class="list-disc list-inside">
                    @foreach($skills as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-400 italic">No skills specified</p>
            @endif
        </div> --}}

        {{-- Skills --}}
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-purple-600 mb-2">Skills</h2>
            @if(!empty($teacher->skills))
                @php
                    $skills = is_array($teacher->skills)
                        ? $teacher->skills
                        : explode(',', $teacher->skills);
                @endphp

                <ul class="list-disc list-inside">
                    @foreach($skills as $skill)
                        <li>{{ trim($skill) }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-400 italic">No skills specified</p>
            @endif
        </div>

    
       
    
        {{-- Academic / Qualifications --}}
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-purple-600 mb-2">Academic Details</h2>
            @foreach($teacher->qualifications as $qualification)
                <div class="border p-4 mb-4 rounded">
                    <p><strong>Degree:</strong> {{ $qualification->degree->degrees ?? '' }}</p>
                    <p><strong>From:</strong> {{ $qualification->academic_from_dates }}</p>
                    <p><strong>To:</strong> {{ $qualification->academic_to_dates }}</p>
                    <p><strong>Subjects:</strong> {{ $qualification->major_subjects }}</p>
                    <p><strong>Institution:</strong> {{ $qualification->institutions }}</p>
                    <p><strong>Grade:</strong> {{ $qualification->grades }}</p>
                </div>
            @endforeach
        </div>
    
        {{-- Experience --}}
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-purple-600 mb-2">Experience Details</h2>
            @foreach($teacher->experiences as $exp)
                <div class="border p-4 mb-4 rounded">
                    <p><strong>Organization:</strong> {{ $exp->organizations }}</p>
                    <p><strong>Title:</strong> {{ $exp->titles }}</p>
                    <p><strong>From:</strong> {{ $exp->experience_from_date }}</p>
                    <p><strong>To:</strong> {{ $exp->experience_to_date }}</p>
    
                    {{-- Experience Certificate --}}
                    @if($exp->certificates)
                        @if (Str::endsWith($exp->certificates, ['.jpg', '.jpeg', '.png']))
                            <img src="{{ asset('storage/' . $exp->certificates) }}" class="w-96 mb-2 rounded shadow" />
                        @elseif (Str::endsWith($exp->certificates, '.pdf'))
                            <iframe src="{{ asset('storage/' . $exp->certificates) }}" class="w-full h-96 mb-2"></iframe>
                        @endif
                        <a href="{{ asset('storage/' . $exp->certificates) }}" target="_blank" class="px-4 py-2 bg-blue-600 text-white rounded-lg">View / Download</a>
                    @endif
                </div>
            @endforeach
        </div>
    
        <a href="{{ route('teachers.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg">Back to List</a>
    </div>
    

{{-- <script>
$(document).ready(function(){
    // Navigation between sections
    function showSection(section, step){
        $('#intro-section, #skills-section, #academic-section, #experience-section').addClass('hidden');
        $(section).removeClass('hidden');

        // Update progress bar
        for(let i=1;i<=4;i++){
            $("#step-"+i).removeClass("bg-blue-500 border-green-500 text-white")
                         .addClass("bg-gray-200 border-gray-400 text-gray-600");
        }
        $("#step-"+step).removeClass("bg-gray-200 border-gray-400 text-gray-600")
                        .addClass("bg-blue-500 border-green-500 text-white");
    }

    $('#intro-next').click(()=>showSection('#skills-section',2));
    $('#skills-back').click(()=>showSection('#intro-section',1));
    $('#skills-next').click(()=>showSection('#academic-section',3));
    $('#academic-back').click(()=>showSection('#skills-section',2));
    $('#academic-next').click(()=>showSection('#experience-section',4));
    $('#experience-back').click(()=>showSection('#academic-section',3));
});
</script> --}}
</body>
</html>
