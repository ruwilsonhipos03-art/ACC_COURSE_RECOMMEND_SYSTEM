<?php

namespace App\Http\Controllers;

use App\Models\AnswerKey;
use App\Models\ExamSubject;
use Illuminate\Http\Request;

class AnswerKeyController extends Controller
{
    // Fetch answer keys with optional exam_id or exam_subject_id filters
    public function index(Request $request)
    {
        $examSubjectId = $request->query('exam_subject_id');
        $examId = $request->query('exam_id');

        $query = AnswerKey::with('examSubject.subject', 'examSubject.exam');

        if ($examSubjectId) {
            $query->where('exam_subject_id', $examSubjectId);
        } elseif ($examId) {
            $query->whereHas('examSubject', function ($q) use ($examId) {
                $q->where('exam_id', $examId);
            });
        }

        $answerKeys = $query->orderBy('question_number')->get();

        return response()->json(['data' => $answerKeys]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'question_number' => 'required|integer|min:1',
            'correct_answer' => 'required|string|max:255',
        ]);

        $answerKey = AnswerKey::findOrFail($id);
        $answerKey->update($validated);

        return response()->json($answerKey);
    }

    public function destroy($id)
    {
        $answerKey = AnswerKey::findOrFail($id);
        $answerKey->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
