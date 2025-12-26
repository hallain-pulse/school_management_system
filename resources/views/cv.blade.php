<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $teacher->first_name }} {{ $teacher->last_name }} - CV</title>
    <style>
        /* Tailwind-like minimal styling for PDF */
        body { font-family: sans-serif; background-color: #f7fafc; margin: 0; padding: 0; }
        .container { width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
        .header { display: flex; align-items: center; gap: 20px; margin-bottom: 20px; }
        .profile-img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #4f46e5; }
        .name { font-size: 28px; font-weight: bold; color: #1e40af; }
        .email, .status { font-size: 14px; color: #4b5563; }
        .section { margin-top: 20px; }
        .section h2 { font-size: 20px; font-weight: bold; border-bottom: 2px solid #e5e7eb; padding-bottom: 4px; margin-bottom: 10px; }
        .badge { display: inline-block; padding: 2px 8px; margin: 2px; border-radius: 9999px; font-size: 12px; color: white; background-color: #4f46e5; }
        .sub-badge { background-color: #10b981; }
        .info { margin-bottom: 4px; font-size: 14px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .table th, .table td { border: 1px solid #e5e7eb; padding: 6px; text-align: left; font-size: 14px; }
        .table th { background-color: #f3f4f6; }
        a { color: #2563eb; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            @if($teacher->profile_image && \Storage::disk('public')->exists($teacher->profile_image))
    <img src="{{ public_path('storage/'.$teacher->profile_image) }}" 
         alt="Profile" class="w-24 h-24 rounded-full object-cover">
@else
    <div class="w-24 h-24 rounded-full bg-gray-300 flex items-center justify-center">
        <span class="text-gray-600 font-semibold">No Photo</span>
    </div>
@endif

            <div>
                <div class="name">{{ $teacher->first_name }} {{ $teacher->last_name }}</div>
                <div class="email">{{ $teacher->email }}</div>
                <div class="status">Status: {{ ucfirst($teacher->status ?? 'N/A') }}</div>
                <div class="info">Gender: {{ $teacher->gender ?? '-' }}</div>
                <div class="info">Province: {{ $teacher->province ?? '-' }}</div>
                <div class="info">Available From: {{ \Carbon\Carbon::parse($teacher->available_from)->format('d M, Y') ?? '-' }}</div>
                <div class="info">Date of Birth: {{ \Carbon\Carbon::parse($teacher->dob)->format('d M, Y') ?? '-' }}</div>
            </div>
        </div>

        <!-- Skills -->
        <div class="section">
            <h2>Skills</h2>
            @php
                $skills = is_array($teacher->skills) ? $teacher->skills : explode(',', $teacher->skills ?? '');
            @endphp
            @if(count($skills) > 0)
                @foreach($skills as $skill)
                    <span class="badge">{{ $skill }}</span>
                @endforeach
            @else
                <div>No skills recorded</div>
            @endif
        </div>

        <!-- Subjects -->
        <div class="section">
            <h2>Subjects You Can Teach</h2>
            @php
                $subjects = is_array($teacher->subjects_you_can_teach) ? $teacher->subjects_you_can_teach : explode(',', $teacher->subjects_you_can_teach ?? '');
            @endphp
            @if(count($subjects) > 0)
                @foreach($subjects as $subject)
                    <span class="badge sub-badge">{{ $subject }}</span>
                @endforeach
            @else
                <div>No subjects recorded</div>
            @endif
        </div>

        <!-- Qualifications -->
        <div class="section">
            <h2>Qualifications</h2>
            @if($teacher->qualifications->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Degree</th>
                            <th>Institution</th>
                            <th>Major Subjects</th>
                            <th>Grade</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teacher->qualifications as $qual)
                        <tr>
                            <td>{{ $qual->degree->name ?? '-' }}</td>
                            <td>{{ $qual->institutions ?? '-' }}</td>
                            <td>{{ $qual->major_subjects ?? '-' }}</td>
                            <td>{{ $qual->grades ?? '-' }}</td>
                            <td>{{ $qual->academic_from_dates ?? '-' }} - {{ $qual->academic_to_dates ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div>No qualifications recorded</div>
            @endif
        </div>

        <!-- Experience -->
        <div class="section">
            <h2>Experience</h2>
            @if($teacher->experiences->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Organization</th>
                            <th>Duration</th>
                            {{-- <th>Certificate</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teacher->experiences as $exp)
                        <tr>
                            <td>{{ $exp->titles ?? '-' }}</td>
                            <td>{{ $exp->organizations ?? '-' }}</td>
                            <td>{{ $exp->experience_from_dates ?? '-' }} - {{ $exp->experience_to_dates ?? '-' }}</td>
                            {{-- <td>
                                @if($exp->certificates && \Storage::disk('public')->exists($exp->certificates))
                                    <a href="{{ asset('storage/'.$exp->certificates) }}">View</a>
                                @else
                                    No certificate
                                @endif
                            </td> --}}
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div>No experience recorded</div>
            @endif
        </div>

        <!-- Assigned Classes -->
        <div class="section">
            <h2>Assigned Classes</h2>
            @if($teacher->classes->count() > 0)
                <ul>
                    @foreach($teacher->classes as $class)
                        <li>{{ $class->schoolClass->name ?? '-' }}</li>
                    @endforeach
                </ul>
            @else
                <div>No classes assigned</div>
            @endif
        </div>
    </div>
</body>
</html>
