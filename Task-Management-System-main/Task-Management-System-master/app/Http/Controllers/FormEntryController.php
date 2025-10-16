<?php

namespace App\Http\Controllers;

use App\Models\FormEntry;
use Illuminate\Http\Request;
use App\Models\TemporaryFormData;
use App\Models\Data;
use Illuminate\Support\Facades\Validator;

class FormEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('index');
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     //
    // }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     dd('error');
    //     $request->validate([
    //         'session_id' => 'required|string',
    //         'field_name' => 'required|string',
    //         'field_value' => 'nullable|string',
    //     ]);
    
    //     // Store or update data
    //     TemporaryFormData::updateOrCreate(
    //         [
    //             'session_id' => $request->session_id,
    //             'field_name' => $request->field_name,
    //         ],
    //         [
    //             'field_value' => $request->field_value,
    //         ]
    //     );
    
    //     return response()->json(['message' => 'Data saved successfully']);
    // }


    // public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'session_id' => 'required|string',
    //         'form_submitted' => 'nullable|boolean',
    //         'name' => 'string|max:255',
    //         'phone' => 'regex:/^[6-9]\d{9}$/', 
    //         'email' => 'email',
    //     ]);
        
    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()], 422);
    //     }
    
    //     $entry = Data::where('session_id', $request->session_id)->first();
    //     $formData = $entry ? json_decode($entry->form_data, true) : [];
    
    //     if ($request->form_submitted == "1") {
    //         // If form is submitted, save all form fields and mark as submitted
    //         $formData = $request->except(['session_id', '_token', 'form_submitted']);
    //         $isSubmitted = 1; // Mark as submitted
    //     } else {
    //         // Auto-save single field
    //         $request->validate([
    //             'field_name' => 'required|string',
    //             'field_value' => 'nullable|string',
    //         ]);
    //         $formData[$request->field_name] = $request->field_value;
    //         $isSubmitted = $entry ? $entry->is_submitted : 0; // Retain existing value
    //     }
    
    //     // Update or create entry
    //     if ($entry) {
    //         $entry->update([
    //             'form_data' => json_encode($formData),
    //             'is_submitted' => $isSubmitted, // Update is_submitted
    //         ]);
    //     } else {
    //         Data::create([
    //             'session_id' => $request->session_id,
    //             'form_data' => json_encode($formData),
    //             'is_submitted' => $isSubmitted, // Set is_submitted value
    //         ]);
    //     }
    
    //     return response()->json(['message' => $request->form_submitted == "1" ? 'Form submitted successfully' : 'Data saved successfully']);
    // }

    public function store(Request $request)
    {
        // dd();
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string',
            'form_type' => 'required|string',
            'form_submitted' => 'nullable|boolean',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|regex:/^[6-9]\d{9}$/',
            'email' => 'nullable|email',
            'user_type' => 'nullable|string',
            'website_type' => 'nullable|string',
            'user_message' => 'nullable|string',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
    
        // Find the record with the provided session_id
        $entry = Data::where('session_id', $request->session_id)->first();
    
        // If form is submitted, update is_submitted to 1 and save all data
        if ($request->form_submitted == "1") {
            if ($entry) {
                $entry->update([
                    'form_data' => json_encode($request->except(['session_id', '_token', 'form_submitted', 'form_type'])),
                    'is_submitted' => 1,
                ]);
            } else {
                Data::create([
                    'session_id' => $request->session_id,
                    'form_data' => json_encode($request->except(['session_id', '_token', 'form_submitted', 'form_type'])),
                    'is_submitted' => 1,
                    'form_type' => $request->form_type,
                ]);
            }
    
            return response()->json(['message' => 'Form submitted successfully']);
        }
    
        // Handling field-by-field saving (auto-save)
        if (!$entry) {
            Data::create([
                'session_id' => $request->session_id,
                'form_data' => json_encode([$request->field_name => $request->field_value]),
                'is_submitted' => 0,
                'form_type' => $request->form_type,
            ]);
        } else {
            $formData = json_decode($entry->form_data, true);
            $formData[$request->field_name] = $request->field_value;
    
            $entry->update([
                'form_data' => json_encode($formData),
            ]);
        }
    
        return response()->json(['message' => 'Data saved successfully']);
    }
    
    

    
    


    /**
     * Display the specified resource.
     */
    // public function show(FormEntry $formEntry)
    // {
    //     //
    // }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit(FormEntry $formEntry)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, FormEntry $formEntry)
    // {
    //     //
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(FormEntry $formEntry)
    // {
    //     //
    // }
}
