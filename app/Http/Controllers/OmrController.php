<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use Illuminate\Support\Facades\Storage;

class OmrController extends Controller
{
    public function detectAnswers(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|integer|exists:exams,id',
        ]);

        $exam = Exam::findOrFail($request->exam_id);

        if (!$exam->image_path || !Storage::disk('public')->exists($exam->image_path)) {
            return response()->json(['message' => 'Exam image not found.'], 404);
        }

        try {
            $pythonScript = base_path('omr/detect_bubbles.py'); // path to your Python script
            $examImagePath = storage_path('app/public/' . $exam->image_path);

            // ✅ Capture stdout AND stderr from Python
            $pythonPath = 'python3'; // or 'python' depending on your environment
            $command = escapeshellcmd("$pythonPath $pythonScript $examImagePath") . " 2>&1";
            $output = shell_exec($command);

            // ✅ Log the raw Python output
            \Log::info("Python output for exam {$exam->id}: " . $output);

            // 🧠 Clean Python output before decoding JSON
            $jsonStart = strpos($output, '{');
            if ($jsonStart !== false) {
                $cleanJson = substr($output, $jsonStart);
                $result = json_decode($cleanJson, true);
            } else {
                $result = null;
            }


            if (!$result || isset($result['error'])) {
                return response()->json([
                    'message' => 'Bubble detection failed.',
                    'error' => $result['error'] ?? 'Unknown Python error',
                    'raw_output' => $output,
                ], 500);
            }

            // ✅ Save debug image path if returned
            if (isset($result['debug'])) {
                $exam->debug_file_path = 'debug/' . basename($result['debug']);
                $exam->save();
            }

            return response()->json([
                'message' => 'Detection complete!',
                'exam_id' => $exam->id,
                'debug_file_path' => $exam->debug_file_path,
            ]);
        } catch (\Throwable $e) {
            \Log::error("Bubble detection exception: {$e->getMessage()}\n{$e->getTraceAsString()}");
            return response()->json([
                'message' => 'Bubble detection failed.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
