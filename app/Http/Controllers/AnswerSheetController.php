<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AnswerSheetController extends Controller
{
    public function generate(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|string',
            'count' => 'required|integer|min:1',
        ]);

        $examId = $request->exam_id;
        $count = $request->count;

        $sheets = [];

        // Generate exam QR once
        $examQr = base64_encode(
            QrCode::format('png')->size(100)->generate("Exam: {$examId}")
        );

        for ($i = 1; $i <= $count; $i++) {
            // Generate sheet QR for each sheet
            $sheetQr = base64_encode(
                QrCode::format('png')->size(100)->generate("Sheet {$i} | Exam: {$examId}")
            );

            $sheets[] = [
                'sheetNumber' => $i,
                'sheetQr' => $sheetQr,
                'examQr' => $examQr
            ];
        }

        $fileName = "answer_sheets_{$examId}.pdf";

        // Load the view
        $pdf = Pdf::loadView('pdf.bubble_sheet', [
            'sheets' => $sheets
        ])->setPaper('letter', 'portrait');

        // Instead of saving, return download response
        return $pdf->download($fileName);
    }
}
