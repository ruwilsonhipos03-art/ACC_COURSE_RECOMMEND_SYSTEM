<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::post('/detect-answers', function (Request $request) {
    $request->validate([
        'sheet' => 'required|image|mimes:png,jpg,jpeg'
    ]);

    // Create a temporary file
    $tempPath = tempnam(sys_get_temp_dir(), 'omr_');
    $uploaded = $request->file('sheet');
    $uploaded->move(dirname($tempPath), basename($tempPath) . '.' . $uploaded->getClientOriginalExtension());
    $imagePath = $tempPath . '.' . $uploaded->getClientOriginalExtension();

    // Run Python script
    $python = 'python'; // Or full path to your python executable
    $script = base_path('omr/detect_bubbles.py');
    $command = escapeshellcmd("$python \"$script\" \"$imagePath\"");
    $output = shell_exec($command);

    // Delete temp file after use
    @unlink($imagePath);

    // Decode Python's JSON output
    $answers = json_decode($output, true);

    return response()->json($answers);
});
