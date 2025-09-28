<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InstructorController extends Controller
{
    public function index()
    {
        $instructors = Instructor::with('user')->get();
        return response()->json($instructors);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:users,username',
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'extension_name' => 'nullable|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        DB::beginTransaction();
        try {
            // Create User
            $user = User::create([
                'username' => $validated['username'],
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'],
                'extension_name' => $validated['extension_name'] ?? null,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'instructor',
            ]);

            // Create Instructor
            $instructor = Instructor::create([
                'user_id' => $user->id,
                'instructor_number' => 'INST-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT),
            ]);

            DB::commit();
            return response()->json([
                'message' => 'Instructor created successfully',
                'instructor' => $instructor->load('user'),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $instructor = Instructor::with('user')->findOrFail($id);
        return response()->json($instructor);
    }

    public function update(Request $request, $id)
    {
        $instructor = Instructor::with('user')->findOrFail($id);

        $validated = $request->validate([
            'username' => 'required|string|unique:users,username,' . $instructor->user->id,
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'extension_name' => 'nullable|string',
            'email' => 'required|email|unique:users,email,' . $instructor->user->id,
            'password' => 'nullable|string|min:6',
        ]);

        DB::beginTransaction();
        try {
            // Update User
            $instructor->user->update([
                'username' => $validated['username'],
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'],
                'extension_name' => $validated['extension_name'] ?? null,
                'email' => $validated['email'],
                'password' => !empty($validated['password'])
                    ? Hash::make($validated['password'])
                    : $instructor->user->password,
            ]);

            DB::commit();
            return response()->json([
                'message' => 'Instructor updated successfully',
                'instructor' => $instructor->load('user'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $instructor = Instructor::with('user')->findOrFail($id);

        DB::beginTransaction();
        try {
            $instructor->delete();
            $instructor->user->delete();
            DB::commit();
            return response()->json(['message' => 'Instructor and user deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
