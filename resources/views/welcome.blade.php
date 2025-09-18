<x-layout>
<div  class="bg-gradient-to-r from-teal-100 via-white to-blue-100 shadow-md py-4">

<div x-data="{ showLogin: false }" class="relative z-10">
  <!-- Top Bar -->
    <div class="flex flex-col md:flex-row items-center justify-between px-6 md:px-12 gap-4 text-teal-600">
        <div class="flex flex-col md:flex-row items-center gap-4 text-[20px] md:text-base font-bold">
        {{-- Contact Info --}}
        </div>
        <button  
        @click="showLogin = true"
        class="bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-full flex items-center gap-2 transition"
        >
        <span>Login</span>
        <i class="fa-solid fa-arrow-right"></i>
        </button>
    </div>

  <!-- Login Modal -->
  <div 
    x-show="showLogin"
    x-transition
    @click.outside="showLogin = false"
    class="absolute top-20 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md px-4"
    style="display: none;" <!-- Ensures Alpine hides it initially -->
  
    <div class="bg-white rounded-xl shadow-xl p-6 sm:p-8 border border-gray-200">
      <h2 class="text-[24px] sm:text-4xl text-center font-semibold text-teal-700 mb-6">Login</h2>

      <form method="POST" action="{{ route('login.auth') }}">
        @csrf
        <x-text id="email" name="email" type="email" placeholder="Email address" />
        <x-text id="password" name="password" type="password" placeholder="Password" />

        <button
          type="submit"
          class="w-full bg-teal-600 hover:bg-teal-500 text-white font-medium py-2 rounded-lg transition duration-300"
        >
          Login
        </button>

        <p class="mt-4 text-sm text-gray-600 text-center">
          Forgot password?
          <a class="text-teal-700 font-medium hover:underline" href="{{ route('login') }}">
            Click here
          </a>
        </p>
      </form>
    </div>
  </div>
</div>



<!-- Bottom Section: Logo + Welcome Message -->
<section class="flex flex-col items-center justify-center px-6 md:px-16 py-12 md:py-24 gap-10 rounded-lg  md:h-screen">
  <div class="flex-shrink-0 text-[54px] font-bold text-teal-700 ">
    <h1>LOGO HERE</h1>
    {{-- <svg xmlns="http://www.w3.org/2000/svg" class="w-[160px] h-[160px]">
      <image href="{{ url('https://images.unsplash.com/photo-1670250492416-570b5b7343b1?q=80&w=1025&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') }}" x="0" y="0" height="160" width="160" />
    </svg> --}}
  </div>

  <div class="max-w-2xl text-center md:text-left text-gray-800 space-y-4">
    <h1 class="text-4xl font-bold leading-tight">
      Welcome to <span class="text-teal-600">Dental Clinic</span>
    </h1>
    <p class="text-lg md:text-xl text-gray-600">
      We believe that a healthy smile is more than just perfect teeth—it's a reflection of your confidence, comfort, and joy.
    </p>
    <div class="mt-4">
      <a href="#services" class="mx-auto px-6 py-3 bg-teal-600 text-white rounded-full shadow hover:bg-teal-700 transition text-lg">
        Set appointment
      </a>
    </div>
  </div>
</section>


  <!-- Section 1 -->
<section class="py-12 px-6 md:px-12">
  <div class="flex flex-col md:flex-row items-center gap-8 max-w-6xl mx-auto">
    <!-- Image -->
    <div class="w-full md:w-[350px]" data-aos="fade-right">
      <img src="https://plus.unsplash.com/premium_photo-1679865370855-5a367b828f9a?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" 
           alt="Beautiful Smile" 
           class="w-full h-[250px] object-cover rounded-r-[80px] shadow-xl transition duration-500 hover:scale-105" />
    </div>

    <!-- Text -->
    <div class="w-full md:w-1/2 text-center md:text-left text-gray-700" data-aos="fade-left">
      <h2 class="text-[24px] font-bold text-teal-600 mb-4">Your Smile Matters</h2>
      <p class="text-lg leading-relaxed">
        Your smile has the power to brighten a room, uplift your spirit, and create lasting connections. That’s why we dedicate ourselves to the art and science of dentistry — because behind every smile is a story worth caring for.
      </p>
    </div>
  </div>
</section>

<!-- Section 2 (Image Right) -->
<section class="py-12 px-6 md:px-12">
  <div class="flex flex-col md:flex-row-reverse items-center gap-8 max-w-6xl mx-auto">
    <!-- Image -->
    <div class="w-full md:w-[250px]" data-aos="fade-right">
      <img src="https://images.unsplash.com/photo-1535953472862-9cc610a70f8a?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" 
           alt="Dentist and patient" 
           class="w-full h-[250px] object-cover rounded-l-[80px] shadow-xl transition duration-500 hover:scale-105" />
    </div>

    <!-- Text -->
    <div class="w-full md:w-1/2 text-center md:text-left text-gray-700" data-aos="fade-left">
      <h2 class="text-[24px] font-bold text-teal-600 mb-4">We Treat You Like Family</h2>
      <p class="text-lg leading-relaxed">
        From the moment you arrive, you are not just a patient to us — you are family. We take the time to listen, understand your needs, and ensure you feel comfortable every step of the way. Our team is committed to providing dental care that blends expert precision with genuine compassion.
      </p>
    </div>
  </div>
</section>

<!-- Section 3 -->
<section class=" py-12 px-6 md:px-12">
  <div class="flex flex-col md:flex-row items-center gap-8 max-w-6xl mx-auto">
    <!-- Image -->
    <div class="w-full md:w-[350px]" data-aos="fade-right">
      <img src="https://images.unsplash.com/photo-1560070201-d3d11effa179?q=80&w=735&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" 
           alt="Dentist and patient" 
           class="w-full h-[250px] object-cover rounded-r-[80px] shadow-xl transition duration-500 hover:scale-105" />
    </div>

    <!-- Text -->
    <div class="w-full md:w-1/2 text-center md:text-left text-gray-600" data-aos="fade-left">
      <h2 class="text-[24px] font-bold text-teal-700 mb-4">Confidence Starts with Care</h2>
      <p class="text-lg leading-relaxed">
        Whether you come to us to restore your smile, ease discomfort, or simply maintain your oral health, our mission remains the same: to help you walk out of our clinic feeling healthier, more confident, and ready to share your brightest smile with the world.
      </p>
    </div>
  </div>
</section>

<footer class="bg-teal-700 text-white py-10 px-6 md:px-16">
  <div class="max-w-7xl mx-auto md:grid-cols-3 gap-8">
    <!-- Contact Info -->
    <div>
      <h2 class="text-xl font-semibold mb-2">Contact Us</h2>
      <p class="text-sm">📍 Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ipsum, culpa?</p>
      <p class="text-sm">📞 (02) 1234-5678</p>
      <p class="text-sm">📧 dental@example.com</p>
    </div>

  </div>

  <!-- Bottom Bar -->
  <div class="mt-10 border-t border-teal-500 pt-4 text-center text-sm text-gray-200">
    &copy; 2025 Umandap Dental Clinic. All rights reserved.
  </div>
</footer>

</x-layout>



{{-- <x-layout>
  <div x-data="{ showLogin: false }" class="relative">
    <!-- Background Section -->
    <div class="flex items-center justify-center min-h-screen bg-cover bg-no-repeat" 
         style="background-image: url('/your-background.jpg')">
      <div class="relative isolate px-6 pt-14 lg:px-8 text-center bg-white/30 backdrop-blur-sm rounded-xl p-10 lg:w-1/2">
        <h1 class="text-[32px] font-semibold tracking-tight text-gray-900 md:text-5xl">Dental Clinic</h1>
        <p class="mt-8 text-gray-500 sm:text-xl/8">
          Anim aute id magna aliqua ad ad non deserunt sunt. Qui irure qui lorem cupidatat commodo.
        </p>
        <div class="mt-10 flex items-center justify-center gap-x-6">
          <button
            @click="showLogin = true"
            class="bg-indigo-600 text-white font-semibold text-base sm:text-lg px-6 py-3 rounded-full shadow-md
                   hover:bg-indigo-500 transition duration-300 ease-in-out
                   focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2">
            Login
            <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Login Modal -->
    <div
      x-show="showLogin"
      x-transition
      class="fixed inset-0 z-50 flex items-center justify-center  bg-opacity-40 px-4"
    >
      <div
        @click.away="showLogin = false"
        class="relative bg-white rounded-xl shadow-lg w-full max-w-md p-6 sm:p-8 z-50"
      >
        <h2 class="text-[24px] sm:text-4xl text-center font-semibold text-indigo-700 mb-6">
          Login
        </h2>

        <form method="POST" action="{{route('login.auth')}}">
          @csrf

          <x-text id="email" name="email" type="email" placeholder="Email address" />
          <x-text id="password" name="password" type="password" placeholder="Password" />

          <button
            type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-3 rounded-lg transition duration-300"
          >
            Login
          </button>

          <p class="mt-4 text-sm text-gray-600 text-center">
            Forgot password?
            <a class="text-indigo-700 font-medium hover:underline" href="{{ route('login') }}">
              Click here
            </a>
          </p>
        </form>
      </div>
    </div>
  </div>
</x-layout> --}}
