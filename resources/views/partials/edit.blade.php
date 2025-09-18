<x-layout>
<x-navigation/>
  <div
    class="bg-white shadow-lg w-full max-w-md p-6 sm:p-8 m-auto mt-4"
  >
    <h2 class="text-4xl text-center font-bold mb-4 text-teal-700">Add Patient</h2>

    <div >
      
    <form method="POST" action="{{ route('store') }}" class="md:grid  grid-cols-4 gap-x-4">
      @csrf

        <div class="md:col-span-4">
          <x-text 
          id="name" 
          name="name" 
          placeholder="Full name"
          :value="old('name', $patient->name)"
           />
        </div>
        <div class="md:col-span-2">
              <x-text
                id="birthdate"
                name="birthdate"
                type="date"
                placeholder="Birthday"
                :value="old('birthdate', $patient->birthdate)"
              />
        </div>
        <div class=" md:col-span-2">
            <x-text
            id="phone_number"
            name="phone_number"
            type="tel"
            placeholder="Phone number"
            :value="old('phone_number', $patient->phone_number)"
            />
        </div>
        <div class="col-span-4">
            <x-text
            id="email"
            name="email"
            type="email"
            placeholder="Email address"
            :value="old('email', $patient->email)"
            />
        </div>
         <div class="col-span-4">
            <x-text
            id="age"
            name="age"
            type="number"
            placeholder="Age"
            :value="old('age', $patient->age)"
            />
        </div>
        <div class="md:col-span-4">
            <x-text 
            id="address" 
            name="address" 
            placeholder="Address" 
            :value="old('address', $patient->address)"
            />
        </div>
        <div class="mb-4 md:col-span-2">
            <label for="gender" class="block text-gray-700"></label>
            <select
                name="gender"
                x-model="gender"
                required
                class="w-full px-4 py-2 border rounded focus:outline-none @error('gender') border-red-500 @enderror"
            >
                <option value="male" {{ old('gender', $patient->gender) === 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender', $patient->gender) === 'female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="md:col-span-2">
          <x-text
          id="occupation"
          name="occupation"
          placeholder="Occupation"
          :value="old('occupation', $patient->occupation )"
        />
        </div>
        
      <button
        type="submit"
        class="w-full bg-teal-600 hover:bg-teal-500 text-white px-4 py-2 rounded focus:outline-none md:col-span-4"
      >
        Submit
    </form>
    </div>
  </div>

</x-layout>