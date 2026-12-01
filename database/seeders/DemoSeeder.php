<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Answer;
use App\Models\Classroom;
use App\Models\ClassroomCategory;
use App\Models\ClassroomStudent;
use App\Models\Content;
use App\Models\ContentStudent;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Models\Status;
use App\Models\StudentPoint;
use App\Models\SubmissionAnswer;
use App\Models\User;
use App\Models\UserAchievement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('DemoSeeder is restricted to local and testing environments.');
        }

        DB::transaction(function () {
            $users = [];
            foreach (['admin', 'teacher', 'student'] as $role) {
                $users[$role] = User::firstOrCreate(['email' => "$role@demo.example.test"], [
                    'name' => ucfirst($role).' Demo', 'password' => Hash::make('local-demo-only'), 'role' => $role,
                    'id_number' => 'DEMO-'.strtoupper($role),
                ]);
            }
            $students = collect([$users['student']]);
            for ($i = 1; $i <= 11; $i++) {
                $students->push(User::firstOrCreate(['email' => "student$i@demo.example.test"], [
                    'name' => sprintf('Student Demo %02d', $i), 'password' => Hash::make('local-demo-only'),
                    'role' => 'student', 'id_number' => sprintf('DEMO-STUDENT-%02d', $i),
                ]));
            }
            $this->call(AchievementSeeder::class);
            $achievement = Achievement::where('slug', 'top-ranker')->firstOrFail();
            $category = ClassroomCategory::where('value', '7A')->firstOrFail();
            $status = Status::where('value', 'active')->firstOrFail();
            foreach (['Mathematics', 'Natural Science', 'Digital Literacy'] as $index => $name) {
                $classroom = Classroom::firstOrCreate(['code' => 'DEMO-CLASS-'.($index + 1)], [
                    'name' => $name, 'description' => 'A fictional classroom for learning demonstrations.',
                    'teacher_id' => $users['teacher']->id, 'category_id' => $category->id, 'status_id' => $status->id,
                    'invite_code' => 'DEMO-INVITE-'.($index + 1),
                ]);
                foreach ($students as $student) {
                    ClassroomStudent::firstOrCreate(['classroom_id' => $classroom->id, 'student_id' => $student->id]);
                }
                $materialContent = Content::where('classroom_id', $classroom->id)->where('title', 'Introduction to '.$name)->first();
                if (! $materialContent) {
                    $material = Material::create(['body' => '<p>A guided introduction with examples and exercises for the demo class.</p>']);
                    $materialContent = $material->content()->create(['classroom_id' => $classroom->id, 'title' => 'Introduction to '.$name, 'description' => 'Explore the core concepts.', 'points' => 20, 'order' => 1]);
                }
                $quizContent = Content::where('classroom_id', $classroom->id)->where('title', $name.' practice quiz')->first();
                if (! $quizContent) {
                    $quiz = Quiz::create(['start_time' => now()->subDays(7), 'end_time' => now()->addDays(14), 'duration_minutes' => 30]);
                    $quizContent = $quiz->content()->create(['classroom_id' => $classroom->id, 'title' => $name.' practice quiz', 'description' => 'Practice what you have learned.', 'points' => 40, 'order' => 2]);
                    for ($q = 1; $q <= 4; $q++) {
                        $question = Question::create(['quiz_id' => $quiz->id, 'question_text' => "Demo question $q for $name?"]);
                        foreach (['Correct example', 'Alternative A', 'Alternative B', 'Alternative C'] as $a => $text) {
                            Answer::create(['question_id' => $question->id, 'answer_text' => $text, 'is_correct' => $a === 0]);
                        }
                    }
                }
                $quiz = $quizContent->contentable;
                foreach ($students as $i => $student) {
                    $complete = $i < 8;
                    ContentStudent::firstOrCreate(['user_id' => $student->id, 'content_id' => $materialContent->id], ['status' => $complete ? 'completed' : 'unlocked', 'completed_at' => $complete ? now()->subDays(2) : null]);
                    if ($complete) {
                        $submission = QuizSubmission::firstOrCreate(['student_id' => $student->id, 'quiz_id' => $quiz->id], ['score' => 100, 'started_at' => now()->subDay(), 'completed_at' => now()->subDay()->addMinutes(10), 'duration_seconds' => 600]);
                        foreach ($quiz->questions as $question) {
                            $correct = $question->answers->firstWhere('is_correct', true);
                            if ($correct) {
                                SubmissionAnswer::firstOrCreate(['quiz_submission_id' => $submission->id, 'question_id' => $question->id], ['answer_id' => $correct->id, 'is_correct' => true]);
                            }
                        }
                        ContentStudent::firstOrCreate(['user_id' => $student->id, 'content_id' => $quizContent->id], ['status' => 'completed', 'score' => 100, 'completed_at' => $submission->completed_at]);
                        StudentPoint::firstOrCreate(['user_id' => $student->id, 'sourceable_type' => Content::class, 'sourceable_id' => $materialContent->id], ['points_earned' => 20, 'description' => 'Completed demo material']);
                        StudentPoint::firstOrCreate(['user_id' => $student->id, 'sourceable_type' => Content::class, 'sourceable_id' => $quizContent->id], ['points_earned' => 100, 'description' => 'Completed demo quiz']);
                        if ($i === 0) {
                            UserAchievement::firstOrCreate(['user_id' => $student->id, 'achievement_id' => $achievement->id], ['unlocked_at' => now()->subDay()]);
                        }
                    }
                }
            }
            foreach ($students as $student) {
                $student->update(['total_points' => StudentPoint::where('user_id', $student->id)->sum('points_earned')]);
            }
        });
    }
}
