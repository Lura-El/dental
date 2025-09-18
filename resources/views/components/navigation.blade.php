<nav class="bg-teal-700 shadow-md px-12 py-6" x-data="{ open: false }">
  <div class="flex justify-between items-center">
    <!-- Logo -->
    <div class="text-[32px] text-white">
      Dental Clinic
    </div>

    @auth
    <!-- Desktop Nav (hidden on small screens) -->
    <div class="md:flex space-x-8 items-center">
      <div class="hidden md:flex space-x-8">
        <a href="{{ route('dashboard') }}"
          class="{{ request()->routeIs('dashboard') ? 'text-teal-500 font-semibold' : 'text-white hover:text-black' }}">
          <i class="fa-solid fa-gauge"></i>
          Dashboard
        </a>
        <a href="{{ route('patient.submit') }}"
          class="{{ request()->routeIs('patient.submit') ? 'text-teal-500 font-semibold' : 'text-white hover:text-black' }}">
          <i class="fa-solid fa-user-plus"></i>
          Add Patient
        </a>
      </div>
    @endauth
    <div class="flex">

        <div x-data="{ open: false }" class="relative md:hidden">
          <!-- Toggle Button -->
          <button @click="open = !open"
            class="mr-4 text-white focus:outline-none z-10">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
              viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>

          <!-- Dropdown Menu -->
          <div x-show="open" @click.away="open = false"
            x-transition
            class="absolute mt-3 space-y-2 bg-teal-700 border border-gray-200 rounded-lg shadow-lg p-4 z-50 w-48">
            
            <a href="{{ route('dashboard') }}"
              class="block text-sm {{ request()->routeIs('dashboard') ? 'text-black font-semibold' : 'text-white hover:text-black' }}">
              Dashboard
            </a>
            <a href="{{ route('patient.submit') }}"
              class="block text-sm {{ request()->routeIs('patient.submit') ? 'text-black font-semibold' : 'text-white hover:text-black' }}">
              Add Patient
            </a>
          </div>
        </div>

      <!-- Profile Dropdown -->
      <div x-data="{ profileOpen: false }" class="relative">
        @auth
        <button @click="profileOpen = !profileOpen"
                class="flex items-center space-x-1 text-white hover:text-black">
            <i class="fas fa-user-circle text-xl"></i>
          <span>{{ auth()->user()->name }}</span>
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 9l-7 7-7-7" />
          </svg>
          
        </button>
        <div x-show="profileOpen" @click.away="profileOpen = false"
             class="absolute right-0 mt-2 w-40 bg-teal-700 border border-gray-200 rounded shadow-lg z-50">
          <a href="{{ route('register') }}"
             class="block px-4 py-2 text-sm text-white hover:text-black">
            Register
          </a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
   
            <button type="submit"
                    class="w-full text-left px-4 py-2 text-sm text-white hover:text-black">
              Logout
            </button>
          </form>
        </div>
        @endauth
      </div>

    </div>

    </div>
    
   
  </div>
 
</nav>
