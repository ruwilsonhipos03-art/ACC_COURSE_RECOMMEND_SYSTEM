<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use Illuminate\Support\Facades\Storage;

class ExamController extends Controller
{
    // ✅ GET all exams
    public function index()
    {
        $exams = Exam::with(['program', 'examSchedule'])->get();

        $exams->transform(function ($exam) {
            $exam->image_url = $exam->image_path
                ? asset('storage/' . $exam->image_path)
                : null;
            $exam->answer_image_url = $exam->answer_image
                ? asset($exam->answer_image)
                : null;
            return $exam;
        });

        return response()->json($exams);
    }

    // ✅ GET single exam
    public function show($id)
    {
        $exam = Exam::with(['program', 'examSchedule'])->findOrFail($id);

        $exam->image_url = $exam->image_path
            ? asset('storage/' . $exam->image_path)
            : null;
        $exam->answer_image_url = $exam->answer_image
            ? asset($exam->answer_image)
            : null;

        return response()->json($exam);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_type' => 'required|string',
            'exam_schedule_id' => 'required|exists:exam_schedules,id',
            'program_id' => 'nullable|exists:programs,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('exams', 'public');
        }

        $exam = Exam::create([
            'exam_type' => $validated['exam_type'],
            'exam_schedule_id' => $validated['exam_schedule_id'],
            'program_id' => $validated['program_id'] ?? null,
            'image_path' => $path,
        ]);

        // ✅ If image exists, run detect_bubbles.py
        if ($path) {
            $debugPath = $this->runOMRScript($path);

            \Log::info('Debug path returned: ' . ($debugPath ?? 'NULL'));

            if ($debugPath) {
                $exam->update(['debug_file_path' => $debugPath]);
            } else {
                \Log::error('Debug path not saved because Python returned null.');
            }
        }

        $exam->load(['program', 'examSchedule']);
        $exam->image_url = $path ? asset('storage/' . $path) : null;
        $exam->answer_image_url = $exam->answer_image ? asset($exam->answer_image) : null;

        return response()->json([
            'message' => 'Exam created successfully',
            'exam' => $exam,
        ]);
    }



    // ✅ UPDATE exam (auto runs detect_bubbles.py)
    public function update(Request $request, $id)
    {
        $exam = Exam::findOrFail($id);

        $validated = $request->validate([
            'exam_type' => 'required|string',
            'exam_schedule_id' => 'required|exists:exam_schedules,id',
            'program_id' => 'nullable|exists:programs,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $exam->image_path;
        if ($request->hasFile('image')) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('image')->store('exams', 'public');
        }

        $exam->update([
            'exam_type' => $validated['exam_type'],
            'exam_schedule_id' => $validated['exam_schedule_id'],
            'program_id' => $validated['program_id'] ?? null,
            'image_path' => $path,
        ]);

        // ✅ Run detect_bubbles.py
        if ($path) {
            $debugPath = $this->runOMRScript($path);
            if ($debugPath) {
                $exam->update(['debug_file_path' => $debugPath]); // make sure the column name matches DB
            }
        }


        $exam->load(['program', 'examSchedule']);
        $exam->image_url = $path ? asset('storage/' . $path) : null;
        $exam->answer_image_url = $exam->answer_image ? asset($exam->answer_image) : null;

        return response()->json([
            'message' => 'Exam updated successfully',
            'exam' => $exam,
        ]);
    }

    // ✅ DELETE exam
    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);

        if ($exam->image_path && Storage::disk('public')->exists($exam->image_path)) {
            Storage::disk('public')->delete($exam->image_path);
        }

        if ($exam->answer_image && file_exists(public_path($exam->answer_image))) {
            unlink(public_path($exam->answer_image));
        }

        $exam->delete();

        return response()->json(['message' => 'Exam deleted successfully']);
    }

    /**
     * 🧠 Helper function: runs detect_bubbles.py and returns relative debug path if successful
     */
    private function runOMRScript(string $relativePath): ?string
    {
        $fullPath = storage_path('app/public/' . $relativePath);
        $pythonPath = base_path('omr/detect_bubbles.py');

        $command = "python \"$pythonPath\" \"$fullPath\" 2>&1";
        $output = [];
        $returnCode = 0;

        exec($command, $output, $returnCode);

        $jsonOutput = implode("", $output);
        \Log::info('OMR raw output: ' . $jsonOutput);

        $decoded = json_decode($jsonOutput, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            \Log::error('OMR JSON decode error: ' . json_last_error_msg());
            return null;
        }

        if (isset($decoded['debug'])) {
            $debugPath = $decoded['debug']; // e.g., "debug/debug_example.jpg"
            \Log::info('OMR debug path: ' . $debugPath);
            return $debugPath; // Store directly in DB
        }

        \Log::error('OMR debug key missing in Python output: ' . $jsonOutput);
        return null;
    }
}
