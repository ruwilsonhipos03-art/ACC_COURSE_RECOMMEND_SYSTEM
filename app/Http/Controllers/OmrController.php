<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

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
            $pythonScript = base_path('omr/detect_bubbles.py');
            $examImagePath = storage_path('app/public/' . $exam->image_path);

            // ✅ Use Symfony Process to capture stdout & stderr separately
            $process = new Process(['python', $pythonScript, $examImagePath]);
            $process->run();

            $stdout = trim($process->getOutput());
            $stderr = trim($process->getErrorOutput());

            \Log::info("OMR stdout for exam {$exam->id}: " . $stdout);
            \Log::info("OMR stderr for exam {$exam->id}: " . $stderr);

            // ✅ Decode clean stdout (JSON)
            $result = json_decode($stdout, true);

            if (!$result || isset($result['error'])) {
                return response()->json([
                    'message' => 'Bubble detection failed.',
                    'error' => $result['error'] ?? 'Invalid JSON output',
                    'stderr' => $stderr,
                ], 500);
            }

            // ✅ Save debug image path if available
            if (isset($result['debug'])) {
                $exam->debug_file_path = $result['debug']; // already relative to storage/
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
