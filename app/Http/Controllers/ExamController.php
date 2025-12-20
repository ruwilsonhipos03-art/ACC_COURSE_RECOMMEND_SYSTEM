<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use Illuminate\Support\Facades\Storage;
use App\Models\AnswerKey;
use App\Models\ExamSubject;

class ExamController extends Controller
{
    // ✅ GET all exams
    public function index()
    {
        $exams = Exam::with(['program', 'examSchedule'])->get();

        $exams->transform(function ($exam) {
            $exam->image_url = $exam->image_path ? asset('storage/' . $exam->image_path) : null;
            $exam->answer_image_url = $exam->answer_image ? asset($exam->answer_image) : null;
            return $exam;
        });

        return response()->json($exams);
    }

    // ✅ GET single exam
    public function show($id)
    {
        $exam = Exam::with(['program', 'examSchedule'])->findOrFail($id);

        $exam->image_url = $exam->image_path ? asset('storage/' . $exam->image_path) : null;
        $exam->answer_image_url = $exam->answer_image ? asset($exam->answer_image) : null;

        return response()->json($exam);
    }

    // ✅ CREATE exam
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

        // Run OMR if image exists
        if ($path) {
            $result = $this->runOMRScript($path);
            if ($result) {
                $exam->update([
                    'debug_file_path' => $result['debug_file_path'],
                    'detected_answers' => json_encode($result['detected_answers'])
                ]);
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

    // ✅ UPDATE exam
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

        // Run OMR script if image exists
        $result = null;
        if ($path) {
            $result = $this->runOMRScript($path);
        }

        $exam->update([
            'exam_type' => $validated['exam_type'],
            'exam_schedule_id' => $validated['exam_schedule_id'],
            'program_id' => $validated['program_id'] ?? null,
            'image_path' => $path,
            'debug_file_path' => $result['debug_file_path'] ?? $exam->debug_file_path,
            'detected_answers' => isset($result['detected_answers'])
                ? json_encode($result['detected_answers'])
                : $exam->detected_answers,
        ]);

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
     * Helper function to run OMR script
     * Returns array with 'debug_file_path' and 'detected_answers'
     */
    private function runOMRScript(string $relativePath): ?array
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

        if (!isset($decoded['debug']) || !isset($decoded['answers'])) {
            \Log::error('OMR result missing required keys.');
            return null;
        }

        return [
            'debug_file_path' => $decoded['debug'],
            'detected_answers' => $decoded['answers']
        ];
    }

    // ✅ Generate answer keys for a given exam subject
    public function generateAnswerKeys(ExamSubject $examSubject)
    {
        $exam = $examSubject->exam;

        if (!$exam->detected_answers) {
            return response()->json(['message' => 'No detected answers found'], 404);
        }

        $answers = json_decode($exam->detected_answers, true);

        $start = $examSubject->start_number;
        $end = $examSubject->end_number;

        for ($q = $start; $q <= $end; $q++) {
            AnswerKey::updateOrCreate(
                [
                    'exam_subject_id' => $examSubject->id,
                    'question_number' => $q,
                ],
                [
                    'correct_answer' => $answers[$q] ?? null
                ]
            );
        }

        return response()->json(['message' => 'Answer keys generated successfully']);
    }
}
