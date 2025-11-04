<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Swiper CSS -->
<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>

    <title>wscubetech</title>
</head>
<body>
  <!-- Swiper JS -->


    {{-- <section class="w-full h-[288px] relative overflow-hidden my-6">
        <!-- Background image -->
        <img
          src="{{ asset('images/school.jpeg')}}"
          alt="Cover"
          class="absolute inset-0 w-full h-full object-cover"
        />
      
        <!-- Overlay Text -->
        <div class="relative z-20 flex justify-end items-end  h-full bg-black/40">
          <h1 class="text-white text-3xl font-bold">School of Instrs</h1>
        </div>
      </section>
       --}}
      <section class="w-full h-[288px] relative overflow-hidden">
        <!-- Main Image -->
        <img
          id="mainImage"
          src="{{ asset('images/school.jpeg') }}"
          alt="Main"
          class="w-full h-full object-cover"
        />
      
        <!-- Thumbnails Row -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-4 z-20">
          <img
            src="{{ asset('images/school1.jpg') }}"
            alt="Thumb 1"
            class="w-16 h-16 object-fit rounded-full border-4 border-white cursor-pointer"
            onclick="switchImage('{{ asset('images/school1.jpg') }}')"
          />
          <img
            src="{{ asset('images/school-2.jpg') }}"
            alt="Thumb 2"
            class="w-16 h-16 object-fit rounded-full border-4 border-white cursor-pointer"
            onclick="switchImage('{{ asset('images/school-2.jpg') }}')"
          />
          <img
            src="{{ asset('images/school3.jpg') }}"
            alt="Thumb 3"
            class="w-16 h-16 object-fit rounded-full border-4 border-white cursor-pointer"
            onclick="switchImage('{{ asset('images/school3.jpg') }}')"
          />

          <div class="relative z-20 flex justify-center items-end  h-full bg-black/40">
            <h1 class="text-white text-3xl font-bold">School of Instrs</h1>
          </div>
        </div>
      </section>
      
      
      <div class="max-w-[1350px] mx-auto grid lg:grid-cols-4 md:grid-cols-2 gap-8 mt-10">
        @auth
        {{-- If Admin → show all 4 cards --}}
        @if(auth()->user()->role->slug === 'admin')
            
            {{-- Students Card --}}
            <a href="/index" class="block h-full">
              <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-blue-500 hover:text-white duration-1000">
                <i class="fas fa-user-graduate text-4xl group-hover:text-white text-blue-500 duration-1000 animate-bounce"></i>
                <h3 class="text-2xl mt-6 mb-2">Students</h3>
                <p class="text-sm">Our Students Our pride</p>
              </div>
            </a>
    
            {{-- Teachers Card --}}
            <a href="/index1" class="block h-full">
              <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-blue-500 hover:text-white duration-1000">
                <i class="fas fa-chalkboard-teacher text-4xl group-hover:text-white text-blue-500 duration-1000 animate-bounce"></i>
                <h3 class="text-2xl mt-6 mb-2">Teachers</h3>
                <p class="text-sm">Professional & cooperative environment</p>
              </div>
            </a>
    
            {{-- Subjects Card --}}
            <a href="/index2" class="block h-full">
              <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-blue-500 hover:text-white duration-1000">
                <i class="fas fa-book text-4xl group-hover:text-white text-blue-500 duration-1000 animate-bounce"></i>
                <h3 class="text-2xl mt-6 mb-2">Subjects</h3>
                <p class="text-sm">Cambridge & Oxford oriented</p>
              </div>
            </a>
    
            {{-- Classes Card --}}
            <a href="/cls"  class="block h-full">
              <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-blue-500 hover:text-white duration-1000">
                <i class="fas fa-chalkboard text-4xl group-hover:text-white text-blue-500 duration-1000 animate-bounce"></i>
                <h3 class="text-2xl mt-6 mb-2">Classes</h3>
                <p class="text-sm">Advanced Technology Teaching</p>
              </div>
            </a>
    
        {{-- If Teacher → show only Teacher card --}}
        @elseif(auth()->user()->role->slug === 'teacher')
    
            <a href="{{ route('teacher.forming') }}" class="block h-full">
              <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-green-500 hover:text-white duration-1000">
                <i class="fas fa-chalkboard-teacher text-4xl group-hover:text-white text-green-500 duration-1000 animate-bounce"></i>
                <h3 class="text-2xl mt-6 mb-2">Teachers Enrolment</h3>
                <p class="text-sm">Manage your profile & subjects</p>
              </div>
            </a>
    
        {{-- If Student → show only Student card --}}
        @elseif(auth()->user()->role->slug === 'student')
    
            <a href="{{ route('student.forming') }}" class="block h-full">
              <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-yellow-500 hover:text-white duration-1000">
                <i class="fas fa-user-graduate text-4xl group-hover:text-white text-yellow-500 duration-1000 animate-bounce"></i>
                <h3 class="text-2xl mt-6 mb-2">Students Enrolment</h3>
                <p class="text-sm">Access your admission form & classes</p>
              </div>
            </a>
    
        @endif

        @endauth

    @guest
        {{-- For guests (not logged in) --}}
        <p class="text-center text-gray-500 col-span-4">
            Please <a href="{{ route('auth') }}" class="text-blue-600 underline">log in</a> to see dashboards.
        </p>
    @endguest
    
    </div>
       









       {{-- old one and real one --}}
      {{-- <div class="max-w-[1350px] mx-auto">
        <h1 class="text-4xl text-center py-[50px] mt-10">Our services</h1>
      </div>
      
      <div class="max-w-[1350px] mx-auto grid lg:grid-cols-4 md:grid-cols-2 gap-8 mt-10">
        
        <a href="/index" class="block h-full">
          <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-blue-500 hover:text-white duration-1000">
            <i class="fas fa-user-graduate text-4xl group-hover:text-white text-blue-500 duration-1000 animate-bounce"></i>
            <h3 class="text-2xl mt-6 mb-2">Students</h3>
            <p class="text-sm">Our Students Our pride</p>
          </div>
        </a>
      
        <a href="/index1" class="block h-full">
          <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-blue-500 hover:text-white duration-1000">
            <i class="fas fa-chalkboard-teacher text-4xl group-hover:text-white text-blue-500 duration-1000 animate-bounce"></i>
            <h3 class="text-2xl mt-6 mb-2">Teachers</h3>
            <p class="text-sm">Professional & cooperative environment</p>
          </div>
        </a>
      
        <a href="/index2" class="block h-full">
          <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-blue-500 hover:text-white duration-1000">
            <i class="fas fa-book text-4xl group-hover:text-white text-blue-500 duration-1000 animate-bounce"></i>
            <h3 class="text-2xl mt-6 mb-2">Subjects</h3>
            <p class="text-sm">Cambridge & Oxford oriented</p>
          </div>
        </a>
      
        <a href="/cls" class="block h-full">
          <div class="h-full flex flex-col items-center justify-between group shadow-lg py-8 px-4 text-center hover:bg-blue-500 hover:text-white duration-1000">
            <i class="fas fa-chalkboard-teacher text-4xl group-hover:text-white text-blue-500 duration-1000 animate-bounce"></i>
            <h3 class="text-2xl mt-6 mb-2">Classes</h3>
            <p class="text-sm">Advanced Technology Teaching</p>
          </div>
        </a>
      
      </div> --}}
      
      

    
   </div>

   {{-- <div class="max-w-[630px] md:py-[80px] justify-between px-6 py-8  flex flex-border border-black mx-10">
    <div class="flex-basis[45%] border-blue">
        <img src="https://images.unsplash.com/photo-1503023345310-bd7c1de61c7d"/>
    </div>
    <div class="flex-basis[55%]">
        <h3 class= "text-2xl text-center py-3 pb-10">Nature</h3>
        <p class="py-30 pb-10 mx-10"> fwefgefgefguefgeufgeugf</p>
        <p class="py-30 pb-10 mx-10"> fwefgefgefguefgeufgeugf</p>
        <p class="py-30 px-5 mx-10"> fwefgefgefguefgeufgeugf</p>
    </div>
   </div> --}}

   <!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<<script>
    function switchImage(src) {
      const mainImg = document.getElementById('mainImage');
      mainImg.src = src;
    }
  </script>
  

</body>
</html>