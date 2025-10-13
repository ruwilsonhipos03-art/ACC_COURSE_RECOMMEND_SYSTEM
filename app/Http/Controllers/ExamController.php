<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use Illuminate\Support\Facades\Storage;

class ExamController extends Controller
{
    // GET all exams
    public function index()
    {
        $exams = Exam::with(['program', 'examSchedule'])->get();

        // ✅ Append full URL for each exam
        $exams->transform(function ($exam) {
            $exam->image_url = $exam->image_path
                ? asset('storage/' . $exam->image_path)
                : null;
            return $exam;
        });

        return response()->json($exams);
    }

    // GET single exam
    public function show($id)
    {
        $exam = Exam::with(['program', 'examSchedule'])->findOrFail($id);

        $exam->image_url = $exam->image_path
            ? asset('storage/' . $exam->image_path)
            : null;

        return response()->json($exam);
    }

    // CREATE exam (handle image upload)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_type' => 'required|string',
            'exam_schedule_id' => 'required|exists:exam_schedules,id',
            'program_id' => 'nullable|exists:programs,id',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // ✅ Store the image file (returns relative path like "exams/abc123.jpg")
        $path = $request->file('image')->store('exams', 'public');

        // ✅ Save only the path in the database
        $exam = Exam::create([
            'exam_type' => $validated['exam_type'],
            'exam_schedule_id' => $validated['exam_schedule_id'],
            'program_id' => $validated['program_id'] ?? null,
            'image_path' => $path,
        ]);

        $exam->load(['program', 'examSchedule']);
        $exam->image_url = asset('storage/' . $path);

        return response()->json([
            'message' => 'Exam created successfully',
            'exam' => $exam,
        ]);
    }

    // DELETE exam
    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);

        // ✅ Delete stored image if it exists
        if ($exam->image_path && Storage::disk('public')->exists($exam->image_path)) {
            Storage::disk('public')->delete($exam->image_path);
        }

        $exam->delete();

        return response()->json(['message' => 'Exam deleted successfully']);
    }
}
