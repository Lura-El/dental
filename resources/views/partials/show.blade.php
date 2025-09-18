<x-layout>
   <x-navigation/>
    <section class="m-8">
        <div class="text-[24px] bg-teal-600 p-.5 text-center text-white my-2">
            <h1>Patient Data</h1>
        </div>
        <div class="text-[18px] m-4">
            <p><strong>Name: </strong><span>{{$patient->name ?? 'N/A'}}</span></p>
            <p><strong>Birthday:</strong> <span>{{$patient->birthdate ?? 'N/A'}}</span></p>
            <p><strong>Phone number: </strong><span>{{$patient->phone_number ?? 'N/A'}}</span></p>
            <p><strong>Email:</strong> <span>{{$patient->email ?? 'N/A'}}</span></p>
            <p><strong>Age: </strong><span>{{$patient->age ?? 'N/A'}}</span></p>
            <p><strong>Address:</strong> <span>{{$patient->address ?? 'N/A'}}</span></p>
            <p><strong>Gender:</strong> <span>{{$patient->gender ?? 'N/A'}}</span></p>
            <p><strong>Occupation:</strong> <span>{{$patient->occupation ?? 'N/A'}}</span></p>
        </div>
    
        <div class="p-1.5 bg-teal-600  rounded-[25px] w-24 text-white mt-2">
            <a href="{{url('/patients/edit/' . $patient->id)}}"  class="flex items-center justify-center gap-1 hover:text-black">
                <i class="fa-regular fa-pen-to-square"></i>
                <span>Edit</span>
            </a>
        </div>
    </section>

    <section class="m-8">

         <div class="text-[24px] bg-teal-600 p-.5 text-center text-white my-2">
            <h1>Procedures</h1>
        </div>

        @foreach($procedures as $procedure)
            @include('partials.show-procedure', ['procedure' => $procedure])
        @endforeach

    </section>
    
</x-layout>