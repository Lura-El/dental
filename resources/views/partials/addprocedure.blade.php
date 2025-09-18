
<x-layout>

  <div class="bg-white shadow-lg w-full max-w-md p-6 sm:p-8 m-auto mt-12">

    <h2 class="text-4xl text-center font-bold mb-4 text-teal-700">Add Procedure</h2>

    <div>
      
    <form method="POST" action="{{ route('procedure.store') }}" class="md:grid  grid-cols-4 gap-x-4">
      @csrf
      
        <input type="hidden" name="patient_id" value="{{ $patient->id }}">
        <div class="md:col-span-4">
          <x-text id="treatment" name="treatment" placeholder="Treatment" />
        </div>
        <div class="md:col-span-4">
              <x-text
                id="amount"
                name="amount"
                placeholder="Amount"
              />
        </div>
        <div class="md:col-span-4">
            Next Appointment
              <x-text
                id="next-appointment"
                name="next_appointment"
                type="date"
              />
        </div>
        </div>
        <div class="col-span-4">
          <x-text
          id="notes"
          name="notes"
          placeholder="Notes"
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