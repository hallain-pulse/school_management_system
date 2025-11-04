<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Auth</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center p-6">
  <div class="w-full max-w-5xl bg-white rounded-2xl shadow-lg overflow-hidden grid grid-cols-1 md:grid-cols-2">
    {{-- Left: Login --}}
    <div class="p-10">
      <h2 class="text-2xl font-semibold mb-6">Welcome back,</h2>

      @if ($errors->any() && old('_form')==='login')
        <div class="mb-4 text-sm text-red-600">{{ $errors->first() }}</div>
      @endif
     

      {{-- i have included route(otp.send) instead of route(login) so that it should first generate OTP --}}
    {{--action="{{ route('otp.send') if you again want otp related aspects add this instead of login  --}}
      <form method="POST" action="{{ route('login') }}">    
        @csrf
        <input type="hidden" name="_form" value="login">
        <label class="block text-sm mb-1">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" class="w-full border rounded p-2 mb-4">

        <label class="block text-sm mb-1">Password</label>
        <input name="password" type="password" class="w-full border rounded p-2 mb-4">

        <div class="flex items-center justify-between mb-6">
          <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember"> Remember me
          </label>
          <a class="text-sm text-blue-600" href="#">Forgot password?</a>
        </div>

        <button class="w-full bg-amber-600 hover:bg-amber-700 text-white rounded py-2 font-semibold">
          Sign in
        </button>
      </form>
    </div>

    {{-- Right: Sign up --}}
    <div class="relative p-10 bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)), url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1200');">
      <div class="text-white">
        <h3 class="text-2xl font-semibold mb-6">New here?</h3>

        @if ($errors->any() && old('_form')==='register')
          <div class="mb-4 text-sm text-red-200">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
          @csrf
          <input type="hidden" name="_form" value="register">

          <label class="block text-sm mb-1">Name</label>
          <input name="name" value="{{ old('name') }}" class="w-full rounded p-2 mb-3 text-gray-900">

          <label class="block text-sm mb-1">Email</label>
          <input name="email" type="email" value="{{ old('email') }}" class="w-full rounded p-2 mb-3 text-gray-900">

          <label class="block text-sm mb-1">Password</label>
          <input name="password" type="password" class="w-full rounded p-2 mb-3 text-gray-900">

          <label class="block text-sm mb-1">Confirm Password</label>
          <input name="password_confirmation" type="password" class="w-full rounded p-2 mb-3 text-gray-900">

          <label class="block text-sm mb-1">Role</label>
          <select name="role_id" class="w-full rounded p-2 mb-6 text-gray-900">
            <option value="">Select role</option>
            @foreach($roles as $role)
              <option value="{{ $role->id }}" @selected(old('role_id')==$role->id)>{{ $role->name }}</option>
            @endforeach
          </select>

          <button class="w-full bg-white/90 hover:bg-white text-gray-900 rounded py-2 font-semibold">
            Sign up
          </button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
