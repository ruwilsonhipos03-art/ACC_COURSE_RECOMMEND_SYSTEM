<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $exam_subject_id
 * @property int $question_number
 * @property string $correct_answer
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Exam|null $exam
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerKey newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerKey newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerKey query()
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerKey whereCorrectAnswer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerKey whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerKey whereExamSubjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerKey whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerKey whereQuestionNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerKey whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperAnswerKey {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $exam_id
 * @property string $filepath
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Exam $exam
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet query()
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet whereExamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet whereFilepath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AnswerSheet whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperAnswerSheet {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $department_name
 * @property int $office_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Department newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Department newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Department query()
 * @method static \Illuminate\Database\Eloquent\Builder|Department whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Department whereDepartmentName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Department whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Department whereOfficeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Department whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperDepartment {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $exam_schedule_id
 * @property string $exam_type
 * @property int $program_id
 * @property int $instructor_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ExamSchedule $examSchedule
 * @property-read \App\Models\Instructor $instructor
 * @property-read \App\Models\Program $program
 * @method static \Illuminate\Database\Eloquent\Builder|Exam newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam query()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereExamScheduleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereExamType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereInstructorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperExam {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $exam_subject_id
 * @property int $score
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ExamSubject $examSubject
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult query()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult whereExamSubjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult whereScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamResult whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperExamResult {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $exam_date
 * @property string $exam_time
 * @property int $capacity
 * @property string $location
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule query()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule whereCapacity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule whereExamDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule whereExamTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSchedule whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperExamSchedule {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $exam_id
 * @property int $subject_id
 * @property int $total_items
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Exam $exam
 * @property-read \App\Models\Subject $subject
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSubject newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSubject newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSubject query()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSubject whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSubject whereExamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSubject whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSubject whereSubjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSubject whereTotalItems($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSubject whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperExamSubject {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $instructor_number
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Instructor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Instructor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Instructor query()
 * @method static \Illuminate\Database\Eloquent\Builder|Instructor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Instructor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Instructor whereInstructorNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Instructor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Instructor whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInstructor {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $program_id
 * @property string $interview_schedule
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Program $program
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder|Interview newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Interview newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Interview query()
 * @method static \Illuminate\Database\Eloquent\Builder|Interview whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Interview whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Interview whereInterviewSchedule($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Interview whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Interview whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Interview whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Interview whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInterview {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $message
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification query()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperNotification {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $office_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Office newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Office newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Office query()
 * @method static \Illuminate\Database\Eloquent\Builder|Office whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Office whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Office whereOfficeName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Office whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperOffice {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $program_name
 * @property int $department_id
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Department $department
 * @method static \Illuminate\Database\Eloquent\Builder|Program newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Program newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Program query()
 * @method static \Illuminate\Database\Eloquent\Builder|Program whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Program whereDepartmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Program whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Program whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Program whereProgramName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Program whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperProgram {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $student_number
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Student newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Student newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Student query()
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereStudentNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperStudent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $program_id
 * @property string $choice_rank
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Program $program
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder|StudentChoice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentChoice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentChoice query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentChoice whereChoiceRank($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentChoice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentChoice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentChoice whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentChoice whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentChoice whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperStudentChoice {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $subject_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Subject newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Subject newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Subject query()
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereSubjectName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperSubject {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $first_name
 * @property string|null $middle_name
 * @property string $last_name
 * @property string|null $extension_name
 * @property string $username
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property mixed $password
 * @property string $role
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereExtensionName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereMiddleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUsername($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUser {}
}

