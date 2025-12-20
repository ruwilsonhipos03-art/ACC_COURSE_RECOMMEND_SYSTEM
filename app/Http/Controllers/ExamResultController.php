<?php

namespace App\Http\Controllers;

use App\Models\ExamResult;
use Illuminate\Http\Request;

class ExamResultController extends Controller
{
    public function index()
    {
        return ExamResult::with(['student', 'examSubject'])->get();
    }

    public function store(Request $request)
    {
        // optional for future
    }

    public function show(ExamResult $examResult)
    {
        return $examResult->load(['student', 'examSubject']);
    }

    public function update(Request $request, ExamResult $examResult)
    {
        // optional for future
    }

    public function destroy(ExamResult $examResult)
    {
        // optional for future
    }
}
