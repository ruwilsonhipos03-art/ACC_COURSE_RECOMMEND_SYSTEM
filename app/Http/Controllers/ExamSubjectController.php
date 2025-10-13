<?php

namespace App\Http\Controllers;

use App\Models\ExamSubject;
use Illuminate\Http\Request;
use App\Http\Resources\ExamSubjectResource;

class ExamSubjectController extends Controller
{
    /**
     * List all exam subjects
     */
    public function index()
    {
        $examSubjects = ExamSubject::with(['exam', 'subject'])->get();
        return ExamSubjectResource::collection($examSubjects);
    }

    /**
     * Store a new exam subject
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_id'     => 'required|exists:exams,id',
            'subject_id'  => 'required|exists:subjects,id',
            'start_number' => 'required|integer|min:1',
            'end_number'  => 'required|integer|min:1|gte:start_number',
        ]);

        $validated['total_items'] = $validated['end_number'] - $validated['start_number'] + 1;

        $examSubject = ExamSubject::create($validated);

        return response()->json($examSubject, 201);
    }

    /**
     * Update an exam subject
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'exam_id'     => 'required|exists:exams,id',
            'subject_id'  => 'required|exists:subjects,id',
            'start_number' => 'required|integer|min:1',
            'end_number'  => 'required|integer|min:1|gte:start_number',
        ]);

        $validated['total_items'] = $validated['end_number'] - $validated['start_number'] + 1;

        $examSubject = ExamSubject::findOrFail($id);
        $examSubject->update($validated);

        return response()->json($examSubject);
    }

    /**
     * Delete an exam subject
     */
    public function destroy($id)
    {
        $examSubject = ExamSubject::findOrFail($id);
        $examSubject->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
