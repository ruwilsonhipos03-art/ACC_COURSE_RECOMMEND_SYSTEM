<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    // Display all offices
    public function index()
    {
        return response()->json(Office::all());
    }

    // Store new office
    public function store(Request $request)
    {
        $request->validate([
            'office_name' => 'required|string|max:255',
        ]);

        $office = Office::create([
            'office_name' => $request->office_name,
        ]);

        return response()->json(['message' => 'Office created successfully!', 'office' => $office], 201);
    }

    // Show single office
    public function show($id)
    {
        $office = Office::findOrFail($id);
        return response()->json($office);
    }

    // Update office
    public function update(Request $request, $id)
    {
        $request->validate([
            'office_name' => 'required|string|max:255',
        ]);

        $office = Office::findOrFail($id);
        $office->update([
            'office_name' => $request->office_name,
        ]);

        return response()->json(['message' => 'Office updated successfully!', 'office' => $office]);
    }

    // Delete office
    public function destroy($id)
    {
        $office = Office::findOrFail($id);
        $office->delete();

        return response()->json(['message' => 'Office deleted successfully!']);
    }
}
