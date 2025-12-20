<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExamSubject;
use App\Models\AnswerKey;

class ExamSubjectController extends Controller
{
    // ✅ GET all exam subjects
    public function index()
    {
        $subjects = ExamSubject::with(['exam', 'subject'])->get();
        return response()->json($subjects);
    }

    // ✅ CREATE exam subject and generate answer keys automatically
    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
            'start_number' => 'required|integer|min:1',
            'end_number' => 'required|integer|gte:start_number',
        ]);

        $examSubject = ExamSubject::create([
            'exam_id' => $validated['exam_id'],
            'subject_id' => $validated['subject_id'],
            'start_number' => $validated['start_number'],
            'end_number' => $validated['end_number'],
        ]);

        // ✅ Automatically generate answer keys after creating exam subject
        $this->generateAnswerKeys($examSubject);

        $examSubject->load(['exam', 'subject']);

        return response()->json([
            'message' => 'Exam subject created and answer keys generated successfully',
            'exam_subject' => $examSubject
        ]);
    }

    // ✅ UPDATE exam subject
    public function update(Request $request, ExamSubject $examSubject)
    {
        $validated = $request->validate([
            'start_number' => 'required|integer|min:1',
            'end_number' => 'required|integer|gte:start_number',
        ]);

        $examSubject->update($validated);

        // Regenerate answer keys if range changes
        $this->generateAnswerKeys($examSubject);

        return response()->json([
            'message' => 'Exam subject updated and answer keys regenerated successfully',
            'exam_subject' => $examSubject
        ]);
    }

    // ✅ DELETE exam subject
    public function destroy(ExamSubject $examSubject)
    {
        $examSubject->delete();

        return response()->json([
            'message' => 'Exam subject deleted successfully'
        ]);
    }

    // ✅ HELPER: generate answer keys
    private function generateAnswerKeys(ExamSubject $examSubject)
    {
        $exam = $examSubject->exam;

        if (!$exam->detected_answers) {
            return; // no detected answers available
        }

        // Decode JSON string into associative array
        $answers = json_decode($exam->detected_answers, true);

        $start = $examSubject->start_number;
        $end = $examSubject->end_number;

        // Delete keys outside the range
        AnswerKey::where('exam_subject_id', $examSubject->id)
            ->where(function ($query) use ($start, $end) {
                $query->where('question_number', '<', $start)
                    ->orWhere('question_number', '>', $end);
            })
            ->delete();

        // Insert/update keys within the range
        for ($q = $start; $q <= $end; $q++) {
            AnswerKey::updateOrCreate(
                [
                    'exam_subject_id' => $examSubject->id,
                    'question_number' => $q,
                ],
                [
                    'correct_answer' => isset($answers[(string)$q])
                        ? strtoupper($answers[(string)$q])
                        : null
                ]
            );
        }
    }
}
