<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnswerSheet;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AnswerSheetController extends Controller
{
    // Instructor-side: list all sheets with student name
    public function index()
    {
        $sheets = AnswerSheet::with(['student.user']) // eager load student -> user
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($sheet) {
                $studentName = '-';
                if ($sheet->student && $sheet->student->user) {
                    $user = $sheet->student->user;
                    $parts = [
                        $user->first_name,
                        $user->middle_name,
                        $user->last_name,
                        $user->extension_name
                    ];
                    $studentName = implode(' ', array_filter($parts));
                }

                return [
                    'id'           => $sheet->id,
                    'sheet_id'     => $sheet->sheet_id,
                    'exam_id'      => $sheet->exam_id,
                    'status'       => $sheet->status,
                    'created_at'   => $sheet->created_at,
                    'student_name' => $studentName,
                ];
            });

        return response()->json([
            'data' => $sheets
        ]);
    }

    // ❗ Do not rename this function
    public function generate(Request $request, $exam_id)
    {
        $request->validate([
            'count' => 'required|integer|min:1'
        ]);

        try {
            $lastSheetNumber = AnswerSheet::where('exam_id', $exam_id)
                ->max('sheet_number') ?? 0;

            $sheets = [];

            for ($i = 1; $i <= $request->count; $i++) {
                $sheetNumber = $lastSheetNumber + $i;

                $sheetId = sprintf('%02d00%02d', $sheetNumber, $exam_id);

                AnswerSheet::create([
                    'exam_id'      => $exam_id,
                    'sheet_number' => $sheetNumber,
                    'sheet_id'     => $sheetId,
                    'status'       => 'Pending',
                ]);

                $sheets[] = [
                    'sheet_id' => $sheetId,
                    'sheetQr'  => base64_encode(
                        QrCode::format('png')->size(150)->generate($sheetId)
                    ),
                    'examQr'   => base64_encode(
                        QrCode::format('png')->size(150)->generate($exam_id)
                    ),
                ];
            }

            $pdf = Pdf::loadView('pdf.bubble_sheet', [
                'sheets' => $sheets
            ])->setPaper('letter', 'portrait');

            return $pdf->download("answer_sheets_exam_{$exam_id}.pdf");
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate answer sheets: ' . $e->getMessage()
            ], 500);
        }
    }

    // Store or update sheet when student scans
    public function store(Request $request)
    {
        $request->validate([
            'sheet_id'   => 'required',
            'exam_id'    => 'required',
            'student_id' => 'required',
        ]);

        $sheet = AnswerSheet::updateOrCreate(
            ['sheet_id' => $request->sheet_id],
            [
                'exam_id'    => $request->exam_id,
                'student_id' => $request->student_id,
                'status'     => 'Pending',
            ]
        );

        // Eager-load student for full name
        $sheet->load('student');
        $student = $sheet->student;
        $fullName = $student
            ? trim("{$student->first_name} {$student->middle_name} {$student->last_name} {$student->extension_name}")
            : null;

        return response()->json([
            'success' => true,
            'message' => 'Answer sheet saved successfully',
            'data'    => [
                'id'           => $sheet->id,
                'sheet_id'     => $sheet->sheet_id,
                'exam_id'      => $sheet->exam_id,
                'student_name' => $fullName ?: '-',
                'status'       => $sheet->status,
                'created_at'   => $sheet->created_at,
            ],
        ]);
    }

    public function byStudent($studentId)
    {
        $sheets = AnswerSheet::where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'data' => $sheets
        ]);
    }

    public function showBySheetId($sheetId)
    {
        $sheet = AnswerSheet::with('student')->where('sheet_id', $sheetId)->first();

        if (!$sheet) {
            return response()->json([
                'message' => 'Sheet not found'
            ], 404);
        }

        $student = $sheet->student;
        $fullName = $student
            ? trim("{$student->first_name} {$student->middle_name} {$student->last_name} {$student->extension_name}")
            : null;

        return response()->json([
            'data' => [
                'id'           => $sheet->id,
                'sheet_id'     => $sheet->sheet_id,
                'exam_id'      => $sheet->exam_id,
                'student_name' => $fullName ?: '-',
                'status'       => $sheet->status,
                'created_at'   => $sheet->created_at,
            ]
        ]);
    }

    public function uploadSheets(Request $request)
    {
        $request->validate([
            'sheets' => 'required|array',
            'sheets.*' => 'image|mimes:jpeg,png,jpg|max:10240' // max 10MB
        ]);

        $results = [];

        foreach ($request->file('sheets') as $file) {
            // Save file temporarily
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = storage_path('app/temp/' . $filename);
            $file->move(storage_path('app/temp'), $filename);

            // Call Python script
            $command = escapeshellcmd("python3 " . base_path('Check_Answers.py') . " " . $filePath);
            $output = shell_exec($command);

            if (!$output) {
                $results[] = [
                    'file' => $filename,
                    'error' => 'Python script failed'
                ];
                continue;
            }

            $data = json_decode($output, true);

            if (isset($data['error'])) {
                $results[] = [
                    'file' => $filename,
                    'error' => $data['error']
                ];
                continue;
            }

            $sheetId = $data['sheet_id'] ?? null;
            $answers = $data['answers'] ?? [];

            if (!$sheetId) {
                $results[] = [
                    'file' => $filename,
                    'error' => 'No sheet_id found'
                ];
                continue;
            }

            // Update DB
            $sheet = \App\Models\AnswerSheet::where('sheet_id', $sheetId)->first();
            if ($sheet) {
                $sheet->answers = json_encode($answers); // Make sure you have `answers` column
                $sheet->status = 'Completed';
                $sheet->save();
            }

            $results[] = [
                'file' => $filename,
                'sheet_id' => $sheetId,
                'answers' => $answers
            ];
        }

        return response()->json([
            'success' => true,
            'results' => $results
        ]);
    }

    public function destroy($id)
    {
        AnswerSheet::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Answer sheet deleted successfully'
        ]);
    }
}
