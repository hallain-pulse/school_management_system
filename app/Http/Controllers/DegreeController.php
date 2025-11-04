<?php

namespace App\Http\Controllers;

use App\Models\Degree;
use Illuminate\Http\Request;

class DegreeController extends Controller
{
    /**
     * Store a newly created degree in storage.
     */
    public function store(Request $request)
    {
        // Validate the input
        $validated = $request->validate([
            'degrees' => 'required|string|max:255',
        ]);

        // Create a new degree record
        Degree::create($validated);

        // Return a response (redirect or JSON)
        return redirect()->back()->with('success', 'Degree added successfully.');
        // Or, if using API: return response()->json(['message' => 'Degree added successfully']);
    }
}
