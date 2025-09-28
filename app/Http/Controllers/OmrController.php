<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class OmrController extends Controller
{
    public function detectAnswers(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $image = $request->file('image');
        $path = $image->store('exams', 'public');
        $fullPath = storage_path('app/public/' . $path);

        $script = base_path('omr/detect_bubbles.py');

        $process = new Process(['python', $script, $fullPath]);
        $process->run();

        if (!$process->isSuccessful()) {
            Log::error("Python failed", [
                'stderr' => $process->getErrorOutput(),
            ]);
            return response()->json([
                'error' => 'Python script failed',
                'stderr' => $process->getErrorOutput(),
            ], 500);
        }

        $json = $process->getOutput();
        $result = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error("JSON decode failed", [
                'raw_output' => $json,
                'json_error' => json_last_error_msg(),
            ]);
            return response()->json([
                'error' => 'Failed to parse OMR output',
                'raw_output' => $json,
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'answers' => $result['answers'] ?? [],
            'image_url' => Storage::url($path),
        ]);
    }
}
