{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="w-full max-w-md bg-white p-6 rounded-2xl shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-center">Verify OTP</h2>

        {{-- Error Messages --}}
        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-3 mb-4 rounded-lg">
                <ul class="list-disc ml-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- OTP Form --}}
        <form method="POST" action="{{ route('otp.check') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label class="block font-medium">Enter OTP</label>
                <input type="text" name="otp_code" maxlength="6"
                       class="w-full border p-2 rounded-lg focus:ring focus:ring-blue-300"
                       placeholder="6-digit code" required>
            </div>

            <button type="submit"
                    class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600">
                Verify
            </button>
        </form>

        {{-- Timer + Resend --}}
        <div class="mt-6 text-center">
            <p id="timer" class="text-gray-700 font-semibold mb-2">
                OTP expires in <span id="countdown">60</span> seconds
            </p>

            <form method="POST" action="{{ route('otp.send') }}" id="resend-form" class="hidden">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                {{-- ⚠️ NOTE: Password cannot be re-sent blindly. 
                     You’d normally store session state for resend. 
                     For now, keep this placeholder for learning. --}}
                <input type="hidden" name="password" value="dummy">
                <button type="submit"
                        class="text-blue-500 hover:underline">
                    Resend OTP
                </button>
            </form>
        </div>
    </div>

    {{-- jQuery Countdown --}}
    <script>
        $(document).ready(function () {
            let countdown = 60; // 1 minute
            let timer = setInterval(function () {
                countdown--;
                $("#countdown").text(countdown);

                if (countdown <= 0) {
                    clearInterval(timer);
                    $("#timer").text("OTP expired. You can request a new one:");
                    $("#resend-form").removeClass("hidden");
                }
            }, 1000);
        });
    </script>

</body>
</html> --}}
