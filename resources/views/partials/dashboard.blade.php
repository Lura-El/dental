<x-layout>

    <x-navigation/>
    
    <main class=" bg-gradient-to-r from-teal-100 via-white to-blue-100 shadow-md py-4 h-screen">

        @if(session('success'))
        <x-alert type="success" message="{{session('success')}}"/>
        @endif
        @if (session('error'))
        <x-alert type="error" message="{{ session('error') }}" />
        @endif

        <div class="lg:w-1/2 p-4 m-auto">

            <div class="text-[24px] mb-4 bg-teal-600 text-center text-white">
                <h2>Patient Records</h2>
            </div>

            <div class="flex flex justify-end">
                <form action="{{route('search')}}" method="GET" class="flex gap-2">
                    <input type="text" name="query" placeholder="Search..." class="border border-teal-700 px-3 py-2 rounded-md" />
                    <button type="submit" class="bg-teal-600 text-white px-4 py-1 rounded-md hover:bg-teal-500">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
            </div>

            <table>

                <tbody>

                    @foreach($patients as $patient)

                    <tr>
                        <td class="px-4 pr-8 py-2">{{ $patient->name }}</td>
                
                        <td class="px-2 py-2">
                            <a href="{{ url('/patients/show/' . $patient->id) }}" class="flex items-center gap-1 hover:text-teal-500">
                                <i class="fa-regular fa-eye"></i>
                                <span>More info</span>
                            </a>
                        </td>

                        <td class="px-4 py-2">
                            <form action="{{ route('update.status') }}" method="POST">
                                @csrf
                                <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                                <select name="status" id="status" onchange="this.form.submit()">
                                    <option value="no" {{ $patient->status == 'no' ? 'selected' : '' }}>No Appointment</option>
                                    <option value="yes" {{ $patient->status == 'yes' ? 'selected' : '' }}>Appointment</option>
                                </select>
                            </form>
                        </td>

                        @can('update', $patient)
                            <td class="px-2 py-2 hover:text-teal-500">
                                <a href="{{url('/procedures/create/' . $patient->id)}}">
                                    <i class="fa-solid fa-tooth"></i> Add Procedure
                                </a> 
                            </td>
                        @endcan
                    </tr>

                    @endforeach

                </tbody>
                 
            </table>

            <div class="mt-8">{{$patients->links()}}</div>
        </div>
        
    </main>
   
</x-layout>