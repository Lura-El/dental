<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Procedure;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProcedureController extends Controller
{
    public function index()
    {   
        return view('partials.show-procedure');
    }

    public function create(Patient $patient) {

        return view('partials.addprocedure', compact('patient'));
    }

    public function store(Request $request) 
    {
        $validatedData = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'treatment' => 'required|string',
            'amount' => 'required|integer',
            'next_appointment' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $validatedData['assign_dentist'] = Auth::user()->name; 

        Procedure::create($validatedData);

        return redirect()->route('dashboard')->with('success', 'Procedure added succesfully!');
    }

    public function show()
    {
      
    }

    public function edit($id) {
      
        // if (auth()->user()->role !== 'dentist') {
        //     abort(403);
        // }

    }

    public function update(Request $request, $id) {
        // Update resource
    }

    public function destroy($id) {
        // Delete resource
    }
}
