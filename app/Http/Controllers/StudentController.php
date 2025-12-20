<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\ExamSchedule;
use App\Models\StudentExamSchedule;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'username'       => 'required|unique:users,username',
            'first_name'     => 'required|string|max:100',
            'middle_name'    => 'nullable|string|max:100',
            'last_name'      => 'required|string|max:100',
            'extension_name' => 'nullable|string|max:50',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|confirmed|min:6',
        ]);

        return DB::transaction(function () use ($validated) {

            // Generate registration number
            $lastStudent = Student::latest('id')->first();
            $nextId = $lastStudent ? $lastStudent->id + 1 : 1;
            $registrationNumber = 'R-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);

            // Create user
            $user = User::create([
                'username'       => $validated['username'],
                'first_name'     => $validated['first_name'],
                'middle_name'    => $validated['middle_name'] ?? null,
                'last_name'      => $validated['last_name'],
                'extension_name' => $validated['extension_name'] ?? null,
                'email'          => $validated['email'],
                'password'       => Hash::make($validated['password']),
                'role'           => 'student',
            ]);

            // Create student
            $student = Student::create([
                'user_id'        => $user->id,
                'student_number' => $registrationNumber,
            ]);

            // Assign exam schedule based on capacity
            $assignedSchedule = null;
            $examSchedules = ExamSchedule::orderBy('exam_date')->get();

            foreach ($examSchedules as $schedule) {
                $currentCount = StudentExamSchedule::where('schedule_id', $schedule->id)->count();
                if ($currentCount < $schedule->capacity) {
                    $assignedSchedule = $schedule;
                    StudentExamSchedule::create([
                        'student_id' => $student->id,
                        'schedule_id' => $schedule->id,
                        'status' => 'assigned',
                    ]);
                    break;
                }
            }

            // Create notification with exam schedule details
            $message = 'Your account has been created successfully. Your student number is ' . $registrationNumber;
            if ($assignedSchedule) {
                $message .= " Your exam is scheduled on {$assignedSchedule->exam_date} at {$assignedSchedule->exam_time} in {$assignedSchedule->location}.";
            } else {
                $message .= " No exam schedule is currently available. Please contact the admin.";
            }

            Notification::create([
                'user_id' => $user->id,
                'title'   => 'Welcome to ACC!',
                'message' => $message,
            ]);

            // Return response including assigned exam
            return response()->json([
                'message' => 'Registration successful',
                'student' => [
                    'id'             => $student->id,
                    'student_number' => $student->student_number,
                    'first_name'     => $user->first_name,
                    'middle_name'    => $user->middle_name,
                    'last_name'      => $user->last_name,
                    'extension_name' => $user->extension_name,
                    'email'          => $user->email,
                    'exam_date'      => $assignedSchedule ? $assignedSchedule->exam_date : null,
                    'exam_time'      => $assignedSchedule ? $assignedSchedule->exam_time : null,
                    'location'       => $assignedSchedule ? $assignedSchedule->location : null,
                ],
            ], 201);
        });
    }
    // StudentController.php

    // public function dashboard(Request $request)
    // {
    //     $user = $request->user(); // Get authenticated student
    //     $student = $user->student; // Assuming User hasOne Student relationship

    //     // Example stats – adjust based on your DB structure
    //     $examsTaken = DB::table('student_exam_schedules')
    //         ->where('student_id', $student->id)
    //         ->count();

    //     $averageScore = DB::table('student_exam_schedules')
    //         ->where('student_id', $student->id)
    //         ->avg('score'); // Make sure your table has 'score'

    //     $recommendation = $student->program_recommendation ?? null; // If stored on student

    //     return response()->json([
    //         'exams' => $examsTaken,
    //         'averageScore' => $averageScore ? round($averageScore, 2) : 0,
    //         'recommendation' => $recommendation,
    //     ]);
    // }
}
