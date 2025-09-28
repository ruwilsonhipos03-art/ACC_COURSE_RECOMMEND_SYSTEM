<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class StudentListController extends Controller
{
    /**
     * List all students
     */
    public function index(Request $request)
    {
        $query = Student::with('user');

        // Apply filters if provided
        if ($request->filled('exam_type')) {
            $query->where('exam_type', $request->exam_type);
        }

        if ($request->filled('program')) {
            $query->where('program', $request->program);
        }

        $students = $query->get();

        return response()->json($students);
    }


    /**
     * Store a new student
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'        => 'required|string|max:255',
            'middle_initial'    => 'nullable|string|max:5',
            'last_name'         => 'required|string|max:255',
            'extension_name'    => 'nullable|string|max:50',
            'registration_code' => 'required|string|unique:students,registration_code',
            'exam_code'         => 'required|string|max:50',
            'exam_date'         => 'required|date',
            'exam_time'         => 'required',
        ]);

        $student = Student::create($validated);

        return response()->json($student, 201);
    }

    /**
     * Show a single student
     */
    public function show($id)
    {
        $student = Student::findOrFail($id);
        return response()->json($student, 200);
    }

    /**
     * Update student
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'first_name'        => 'sometimes|required|string|max:255',
            'middle_initial'    => 'nullable|string|max:5',
            'last_name'         => 'sometimes|required|string|max:255',
            'extension_name'    => 'nullable|string|max:50',
            'registration_code' => 'required|string|unique:students,registration_code,' . $student->id,
            'exam_code'         => 'required|string|max:50',
            'exam_date'         => 'required|date',
            'exam_time'         => 'required',
        ]);

        $student->update($validated);

        return response()->json($student, 200);
    }

    /**
     * Delete student
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return response()->json(['message' => 'Student deleted'], 200);
    }

    /**
     * Print bubble sheet (PDF + QR Code)
     */
    public function printBubbleSheet($id)
    {
        $student = Student::with('user')->findOrFail($id);

        // QR payload
        $qrData = "{$student->student_number} | {$student->user->last_name}, {$student->user->first_name} | {$student->exam_type} | {$student->program}";
        $qrCode = base64_encode(QrCode::format('png')->size(120)->generate($qrData));

        // Load the Blade view
        $pdf = Pdf::loadView('pdf.bubble_sheet', compact('student', 'qrCode'))
            ->setPaper('A4', 'portrait');

        return $pdf->download("bubble_sheet_{$student->registration_code}.pdf");
    }

    public function printAll(Request $request)
    {
        $examType = $request->query('exam_type');
        $program = $request->query('program');

        // Fetch students with filters
        $students = Student::with('user')
            ->when($examType, fn($q) => $q->where('exam_type', $examType))
            ->when($program, fn($q) => $q->where('program', $program))
            ->get();

        // Generate QR code for each student
        foreach ($students as $student) {
            $student->qrCode = base64_encode(
                QrCode::format('png')->size(90)->generate(
                    "{$student->student_number} | {$student->user->last_name}, {$student->user->first_name}"
                )
            );
        }

        // Load Blade view
        $pdf = Pdf::loadView('pdf.bubble_sheet_all', compact('students'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('bubble_sheets_all.pdf');
    }
}
