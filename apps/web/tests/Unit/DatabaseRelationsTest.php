<?php

namespace Tests\Unit;

use App\Models\Answer;
use App\Models\AuditLog;
use App\Models\Badge;
use App\Models\Bookmark;
use App\Models\Challenge;
use App\Models\Event;
use App\Models\EventChallenge;
use App\Models\Flag;
use App\Models\GlossaryTerm;
use App\Models\Hint;
use App\Models\HintUnlock;
use App\Models\Lab;
use App\Models\LabEvent;
use App\Models\LabInstance;
use App\Models\Lesson;
use App\Models\LessonPrerequisite;
use App\Models\LessonSection;
use App\Models\Module;
use App\Models\Note;
use App\Models\Progress;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Report;
use App\Models\ReviewCard;
use App\Models\Submission;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Track;
use App\Models\User;
use App\Models\UserBadge;
use App\Models\UserSession;
use App\Models\Writeup;
use App\Models\XpEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_34_required_tables_exist(): void
    {
        $tables = [
            'users', 'sessions', 'tracks', 'modules', 'lessons',
            'lesson_prerequisites', 'lesson_sections', 'glossary_terms',
            'quizzes', 'questions', 'answers', 'quiz_attempts',
            'progress', 'notes', 'bookmarks', 'review_cards',
            'labs', 'lab_instances', 'lab_events',
            'challenges', 'flags', 'submissions', 'hints', 'hint_unlocks',
            'writeups', 'xp_events', 'badges', 'user_badges',
            'teams', 'team_members', 'events', 'event_challenges',
            'reports', 'audit_logs',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Cədvəl tapılmadı: {$table}");
        }
    }

    public function test_user_and_curriculum_relations_work(): void
    {
        $user = User::factory()->create();
        $this->assertTrue(Hash::check('Password123!', $user->password_hash));

        $session = UserSession::factory()->create(['user_id' => $user->id]);
        $this->assertTrue($session->user->is($user));
        $this->assertCount(1, $user->userSessions);

        $track = Track::factory()->create();
        $module = Module::factory()->create(['track_id' => $track->id]);
        $lesson1 = Lesson::factory()->create(['module_id' => $module->id, 'code' => 'M00-L01']);
        $lesson2 = Lesson::factory()->create(['module_id' => $module->id, 'code' => 'M00-L02']);

        $prereq = LessonPrerequisite::factory()->create([
            'lesson_id' => $lesson2->id,
            'required_lesson_id' => $lesson1->id,
        ]);
        $this->assertTrue($prereq->lesson->is($lesson2));
        $this->assertTrue($lesson2->prerequisites->contains($lesson1));
        $this->assertTrue($lesson1->requiredBy->contains($lesson2));

        $section = LessonSection::factory()->create(['lesson_id' => $lesson1->id]);
        $this->assertTrue($section->lesson->is($lesson1));

        $glossary = GlossaryTerm::factory()->create();
        $this->assertNotEmpty($glossary->term);
    }

    public function test_quiz_learning_and_review_relations_work(): void
    {
        $user = User::factory()->create();
        $lesson = Lesson::factory()->create();
        $section = LessonSection::factory()->create(['lesson_id' => $lesson->id]);

        $quiz = Quiz::factory()->create(['lesson_id' => $lesson->id]);
        $question = Question::factory()->create(['quiz_id' => $quiz->id]);
        $answer = Answer::factory()->create(['question_id' => $question->id, 'is_correct' => true]);
        $attempt = QuizAttempt::factory()->create(['quiz_id' => $quiz->id, 'user_id' => $user->id]);

        $this->assertTrue($quiz->lesson->is($lesson));
        $this->assertTrue($question->quiz->is($quiz));
        $this->assertTrue($answer->question->is($question));
        $this->assertTrue($attempt->user->is($user));

        $progress = Progress::factory()->create([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'last_section_id' => $section->id,
        ]);
        $note = Note::factory()->create(['user_id' => $user->id, 'lesson_id' => $lesson->id]);
        $bookmark = Bookmark::factory()->create([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'section_id' => $section->id,
        ]);
        $card = ReviewCard::factory()->create(['user_id' => $user->id, 'question_id' => $question->id]);

        $this->assertTrue($progress->lastSection->is($section));
        $this->assertTrue($note->lesson->is($lesson));
        $this->assertTrue($bookmark->section->is($section));
        $this->assertTrue($card->question->is($question));
    }

    public function test_labs_ctf_teams_events_reports_and_audit_relations_work(): void
    {
        $user = User::factory()->create();
        $reviewer = User::factory()->instructor()->create();
        $lesson = Lesson::factory()->create();

        $lab = Lab::factory()->create(['lesson_id' => $lesson->id]);
        $instance = LabInstance::factory()->create(['lab_id' => $lab->id, 'user_id' => $user->id]);
        $labEvent = LabEvent::factory()->create(['lab_instance_id' => $instance->id]);

        $this->assertTrue($lab->lesson->is($lesson));
        $this->assertTrue($instance->lab->is($lab));
        $this->assertTrue($labEvent->labInstance->is($instance));

        $challenge = Challenge::factory()->create(['lesson_id' => $lesson->id]);
        $flag = Flag::factory()->create(['challenge_id' => $challenge->id, 'user_id' => $user->id]);
        $submission = Submission::factory()->create(['challenge_id' => $challenge->id, 'user_id' => $user->id]);
        $hint = Hint::factory()->create(['challenge_id' => $challenge->id]);
        $hintUnlock = HintUnlock::factory()->create(['hint_id' => $hint->id, 'user_id' => $user->id]);
        $writeup = Writeup::factory()->create(['challenge_id' => $challenge->id, 'author_id' => $user->id]);

        $this->assertTrue($flag->challenge->is($challenge));
        $this->assertTrue($submission->user->is($user));
        $this->assertTrue($hintUnlock->hint->is($hint));
        $this->assertTrue($writeup->author->is($user));

        $xp = XpEvent::factory()->create(['user_id' => $user->id]);
        $badge = Badge::factory()->create();
        $userBadge = UserBadge::factory()->create(['user_id' => $user->id, 'badge_id' => $badge->id]);

        $this->assertTrue($xp->user->is($user));
        $this->assertTrue($userBadge->badge->is($badge));
        $this->assertTrue($user->badges->contains($badge));

        $team = Team::factory()->create(['owner_id' => $user->id]);
        $member = TeamMember::factory()->create(['team_id' => $team->id, 'user_id' => $user->id]);
        $event = Event::factory()->create();
        $eventChallenge = EventChallenge::factory()->create(['event_id' => $event->id, 'challenge_id' => $challenge->id]);
        $report = Report::factory()->create([
            'user_id' => $user->id,
            'challenge_id' => $challenge->id,
            'reviewer_id' => $reviewer->id,
            'score' => 95,
        ]);
        $audit = AuditLog::factory()->create(['actor_id' => $user->id]);

        $this->assertTrue($member->team->is($team));
        $this->assertTrue($eventChallenge->event->is($event));
        $this->assertTrue($report->reviewer->is($reviewer));
        $this->assertTrue($audit->actor->is($user));
    }
}
