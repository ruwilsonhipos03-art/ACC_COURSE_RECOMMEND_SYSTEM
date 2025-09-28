<?php

namespace App\Http\Controllers;

use App\Models\ExamSchedule;
use Illuminate\Http\Request;

class ExamScheduleController extends Controller
{
    public function index()
    {
        return ExamSchedule::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_date' => 'required|date',
            'exam_time' => 'required',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:150',
        ]);

        $exam = ExamSchedule::create($validated);

        return response()->json($exam, 201);
    }

    public function show($id)
    {
        return ExamSchedule::with('students')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $exam = ExamSchedule::findOrFail($id);

        $validated = $request->validate([
            'exam_date' => 'required|date',
            'exam_time' => 'required',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:150',
        ]);

        $exam->update($validated);

        return response()->json($exam);
    }

    public function destroy($id)
    {
        $exam = ExamSchedule::findOrFail($id);
        $exam->delete();

        return response()->json(['message' => 'Exam schedule deleted successfully']);
    }
}
