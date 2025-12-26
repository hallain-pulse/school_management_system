<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Teacher Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
    @php
    use Carbon\Carbon;
@endphp


    <div class="max-w-5xl w-full bg-white shadow-xl rounded-2xl overflow-hidden">

       {{-- Header: Profile Photo + Name --}}
<div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-6 text-white">
    <div class="flex flex-col md:flex-row items-center md:items-start md:justify-between gap-6">

        <div class="flex items-center gap-4">
            @if($teacher->profile_image && \Storage::disk('public')->exists($teacher->profile_image))
                <img src="{{ asset('storage/'.$teacher->profile_image) }}"
                     class="w-28 h-28 rounded-full border-4 border-white object-cover">
            @else
                <div class="w-28 h-28 rounded-full bg-gray-300 flex items-center justify-center border-4 border-white">
                    <span class="text-gray-600 font-semibold">No Photo</span>
                </div>
            @endif

            <div>
                <h1 class="text-3xl font-bold">
                    {{ $teacher->first_name }} {{ $teacher->last_name }}
                </h1>
                <p class="text-gray-200">{{ $teacher->email }}</p>

                <span class="inline-block mt-2 px-3 py-1 text-sm rounded-full
                    {{ $teacher->status === 'accepted' ? 'bg-green-500' :
                       ($teacher->status === 'rejected' ? 'bg-red-500' : 'bg-yellow-400 text-black') }}">
                    {{ ucfirst($teacher->status ?? 'N/A') }}
                </span>
            </div>
        </div>

        <a href="{{ route('teachers.index') }}"
           class="bg-white text-indigo-600 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100">
            ← Back
        </a>
        <a href="{{ route('teacher.cv.download', $teacher->id) }}" 
            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 inline-flex items-center gap-2">
             📄 Download CV
         </a>
         
    </div>
</div>
        {{-- Personal Information --}}
<div>
    <h2 class="text-xl font-semibold mb-4 border-b pb-1 flex items-center gap-2">
        👤 Personal Information
    </h2>

    <div class="grid md:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl border">

        <p><span class="font-semibold">Gender:</span> {{ $teacher->gender ?? '-' }}</p>

        <p><span class="font-semibold">Province:</span> {{ $teacher->province ?? '-' }}</p>

        <p><span class="font-semibold">CNIC:</span> {{ $teacher->cnic ?? '-' }}</p>

        <p>
            <span class="font-semibold">Date of Birth:</span>
            {{ $teacher->date_of_birth
                ? Carbon::parse($teacher->date_of_birth)->format('d M Y')
                : '-' }}
        </p>

        <p>
            <span class="font-semibold">Available From:</span>
            {{ $teacher->available_from
                ? Carbon::parse($teacher->available_from)->format('d M Y')
                : '-' }}
        </p>

        <p>
            <span class="font-semibold">Available To:</span>
            {{ $teacher->available_to
                ? Carbon::parse($teacher->available_to)->format('d M Y')
                : '-' }}
        </p>
    </div>
</div>

        {{-- Body: All Information Sections --}}
        <div class="p-6 space-y-8">

            {{-- Skills & Subjects --}}
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <h2 class="text-xl font-semibold mb-2 border-b pb-1">Skills</h2>
                    @php
                        $skills = is_array($teacher->skills) ? $teacher->skills : explode(',', $teacher->skills ?? '');
                    @endphp
                    <ul class="list-disc ml-5">
                        @forelse($skills as $skill)
                            <li>{{ $skill }}</li>
                        @empty
                            <li>No skills recorded</li>
                        @endforelse
                    </ul>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-2 border-b pb-1">Subjects You Can Teach</h2>
                
                    @php
                        $subjects = is_array($teacher->subjects_you_can_teach)
                            ? $teacher->subjects_you_can_teach
                            : explode(',', $teacher->subjects_you_can_teach ?? '');
                    @endphp
                
                    <div class="flex flex-wrap gap-2 mt-2">
                        @forelse($subjects as $subject)
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                {{ $subject }}
                            </span>
                        @empty
                            <p>No subjects recorded</p>
                        @endforelse
                    </div>
                </div>
                

            {{-- Qualifications --}}
            <div>
                <h2 class="text-xl font-semibold mb-2 border-b pb-1">Qualifications</h2>
                @if($teacher->qualifications->count() > 0)
                    <div class="grid md:grid-cols-2 gap-4">
                        @foreach($teacher->qualifications as $qual)
                            <div class="bg-gray-50 p-4 rounded-lg shadow-sm border">
                                <p><span class="font-semibold">Degree:</span> {{ $qual->degree->name ?? '-' }}</p>
                                <p><span class="font-semibold">Institution:</span> {{ $qual->institutions ?? '-' }}</p>
                                <p><span class="font-semibold">Major Subjects:</span> {{ $qual->major_subjects ?? '-' }}</p>
                                <p><span class="font-semibold">Grade:</span> {{ $qual->grades ?? '-' }}</p>
                                <p><span class="font-semibold">Duration:</span> {{ $qual->academic_from_dates ?? '-' }} - {{ $qual->academic_to_dates ?? '-' }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>No qualifications recorded.</p>
                @endif
            </div>

            {{-- Experience --}}
            <div>
                <h2 class="text-xl font-semibold mb-2 border-b pb-1">Experience</h2>
                @if($teacher->experiences->count() > 0)
                    <div class="grid md:grid-cols-2 gap-4">
                        @foreach($teacher->experiences as $exp)
                            <div class="bg-gray-50 p-4 rounded-lg shadow-sm border">
                                <p><span class="font-semibold">Title:</span> {{ $exp->titles ?? '-' }}</p>
                                <p><span class="font-semibold">Organization:</span> {{ $exp->organizations ?? '-' }}</p>
                                <p><span class="font-semibold">Duration:</span> {{ $exp->experience_from_dates ?? '-' }} - {{ $exp->experience_to_dates ?? '-' }}</p>
                                <p>
                                    <span class="font-semibold">Certificate:</span>
                                    @if($exp->certificates && \Storage::disk('public')->exists($exp->certificates))
                                        <a href="{{ asset('storage/'.$exp->certificates) }}" target="_blank" class="text-blue-600 underline">View Certificate</a>
                                    @else
                                        No Certificate
                                    @endif
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>No experience recorded.</p>
                @endif
            </div>

            {{-- Assigned Classes --}}
            <div>
                <h2 class="text-xl font-semibold mb-2 border-b pb-1">Assigned Classes</h2>
                @if($teacher->classes->count() > 0)
                    <ul class="list-disc ml-5">
                        @foreach($teacher->classes as $class)
                            <li>{{ $class->schoolClass->name ?? '-' }}</li>
                        @endforeach
                    </ul>
                @else
                    <p>No classes assigned.</p>
                @endif
            </div>

            {{-- Uploaded Certificates --}}
            @if($teacher->certificates)
                <div>
                    <h2 class="text-xl font-semibold mb-2 border-b pb-1">Uploaded Certificates</h2>
                    @php
                        $certificates = is_array($teacher->certificates) ? $teacher->certificates : json_decode($teacher->certificates, true) ?? [];
                    @endphp
                    @if(count($certificates) > 0)
                        <ul class="list-disc ml-5">
                            @foreach($certificates as $cert)
                                @if(\Storage::disk('public')->exists($cert))
                                    <li><a href="{{ asset('storage/'.$cert) }}" target="_blank" class="text-blue-600 underline">View Certificate</a></li>
                                @else
                                    <li>File missing</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p>No certificates uploaded.</p>
                    @endif
                </div>
            @endif

        </div>
    </div>
</body>
</html>
