<?php

namespace App\Http\Controllers;

use auth;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Redirect;

class PatientController extends Controller
{
    use AuthorizesRequests;

    public function index() 
    {
        $patients = Patient::orderBy('status', 'desc')->paginate(10);

        return view('partials.dashboard', compact('patients'));
    }

    public function create() 
    {
        // Show form to create a new resource
        return view('partials.addpatient');
    }

    public function store(Request $request): RedirectResponse
    {
        // Save new resource
        $validatedData = $request->validate([
            'name' => 'required|string',
            'birthdate' => 'required|date',
            'phone_number' => 'required|integer',
            'email' => 'required|email',
            'age' => 'required|integer',
            'address' => 'nullable|string',
            'gender' => 'nullable|string',
            'occupation' => 'nullable|string',
            'status' => 'nullable|string',
        ]);
 
        Patient::create($validatedData);
        
        return redirect()->route('dashboard')->with('success', 'New patient added successfully!');
    
    }

    public function show(Patient $patient): View 
    {
        return view('partials.show', [
            'patient' => $patient,
            'procedures' => $patient->procedures,
        ]);
    }


    public function edit(Patient $patient): View
    {
        return view('partials.edit', compact('patient'));
    }

    public function update(Patient $patient): RedirectResponse
    {

        $this->authorize('update', $patient);

        // $patient->delete();

        return redirect()->route('dashboard')->with('success', 'Patient record updated');
    }

    public function search(Request $request)
    {
        $keywords = strtolower($request->input('query'));

        $query = Patient::query();

        if ($keywords) {
        $query->where(function ($q) use ($keywords) {
            $q->whereRaw('LOWER(name) like ?', ['%' . $keywords . '%']);
        });
    }

        $patients = $query->get();
        return view('partials.dashboard', compact('patients'));

    }

    public function updateStatus(Request $request) 
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'status' => 'required|in:yes,no'
        ]);

        $patient = Patient::find($request->patient_id);
        $patient->status = $request->status;
        $patient->save();

        return back()->with('success', 'Status updated successfully');
    }

    
    


}
