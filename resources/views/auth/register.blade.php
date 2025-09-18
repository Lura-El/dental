<x-layout>
  <x-navigation/>

  <div
    class="bg-white shadow-lg w-full max-w-md p-6 sm:p-8 m-auto mt-4"
  >
    <h2 class="text-4xl text-center font-bold mb-4 text-teal-700">Register</h2>
    <form method="POST" action="{{ route('register.submit') }}">
      @csrf
      <x-text id="name" name="name" placeholder="Full name" />
      
      <div class="mb-4">
            <label for="role" class="block text-gray-700"></label>
            <select
              id="role"
              name="role"
              x-model="role"
              required
              class="w-full px-4 py-2 border rounded focus:outline-none @error('role') border-red-500 @enderror"
            >
              <option value="dentist">Dentist</option>
              <option value="receptionist" selected>Receptionist</option>
            </select>
      </div>
      <x-text
        id="email"
        name="email"
        type="email"
        placeholder="Email address"
      />
      <x-text
        id="password"
        name="password"
        type="password"
        placeholder="Password"
      />
      <x-text
        id="password_confirmation"
        name="password_confirmation"
        type="password"
        placeholder="Confirm Password"
      />
      <button
        type="submit"
        class="w-full bg-teal-600 hover:bg-teal-500 text-white px-4 py-2 rounded focus:outline-none"
      >
        Register
      </button>

      <p class="mt-4 text-gray-500">
        Already have an account?
        <a class="text-teal-700" href="{{route('login')}}">Login</a>
      </p>
    </form>
  </div>

</x-layout>