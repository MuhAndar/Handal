<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\StudentSurveyQuestion;
use App\Models\StudentSurveyResponse;
use App\Models\Survey;
use App\Models\SurveyCategory;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionOption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HandalSystemTest extends TestCase
{
    use RefreshDatabase;

    private function seedUsersAndSchools(): array
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $validator = User::create([
            'name' => 'Validator',
            'email' => 'validator@test.local',
            'password' => Hash::make('password'),
            'role' => 'validator',
            'status' => 'active',
        ]);

        $schoolUserA = User::create([
            'name' => 'SMPN 1 Test',
            'email' => 'schoola@test.local',
            'password' => Hash::make('password'),
            'role' => 'school',
            'status' => 'active',
        ]);

        $schoolA = School::create([
            'user_id' => $schoolUserA->id,
            'name' => 'SMPN 1 Test',
            'address' => 'Jl. Test 1',
            'jenjang' => 'SMP',
            'npsn' => '11111111',
            'is_student_survey_open' => true,
        ]);

        $schoolUserB = User::create([
            'name' => 'SDN 2 Test',
            'email' => 'schoolb@test.local',
            'password' => Hash::make('password'),
            'role' => 'school',
            'status' => 'active',
        ]);

        $schoolB = School::create([
            'user_id' => $schoolUserB->id,
            'name' => 'SDN 2 Test',
            'address' => 'Jl. Test 2',
            'jenjang' => 'SD',
            'npsn' => '22222222',
            'is_student_survey_open' => true,
        ]);

        return compact('admin', 'validator', 'schoolUserA', 'schoolA', 'schoolUserB', 'schoolB');
    }

    private function seedAssessmentQuestions(): array
    {
        $cat1 = SurveyCategory::create(['name' => 'SDM & Literasi Digital', 'weight' => 1]);
        $q1 = SurveyQuestion::create(['category_id' => $cat1->id, 'question_text' => 'Q1', 'type' => 'mcq', 'weight' => 1]);
        $q1Opt1 = SurveyQuestionOption::create(['question_id' => $q1->id, 'option_text' => 'Opt 1', 'score_value' => 1]);
        $q1Opt5 = SurveyQuestionOption::create(['question_id' => $q1->id, 'option_text' => 'Opt 5', 'score_value' => 5]);

        $cat2 = SurveyCategory::create(['name' => 'Infrastruktur Digital', 'weight' => 2]);
        $q2 = SurveyQuestion::create(['category_id' => $cat2->id, 'question_text' => 'Q2', 'type' => 'mcq', 'weight' => 1]);
        $q2Opt0 = SurveyQuestionOption::create(['question_id' => $q2->id, 'option_text' => 'Tidak ada', 'score_value' => 0]);
        $q2Opt5 = SurveyQuestionOption::create(['question_id' => $q2->id, 'option_text' => 'Sangat Baik', 'score_value' => 5]);

        return compact('cat1', 'cat2', 'q1', 'q1Opt1', 'q1Opt5', 'q2', 'q2Opt0', 'q2Opt5');
    }

    public function test_public_pages_load_without_errors(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/speed-coding')->assertStatus(200);
        $this->get('/pengajuan-akun')->assertStatus(200);
        $this->get('/ranking-sekolah')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
    }

    public function test_rbac_and_idor_protections(): void
    {
        $ctx = $this->seedUsersAndSchools();

        // Guest redirected to login
        $this->get('/school/dashboard')->assertRedirect('/login');
        $this->get('/validator/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');

        // School user cannot access admin, validator, or student survey toggle
        $this->actingAs($ctx['schoolUserA'])
            ->get('/admin/users')
            ->assertStatus(403);

        $this->actingAs($ctx['schoolUserA'])
            ->get('/validator/dashboard')
            ->assertStatus(403);

        $this->actingAs($ctx['schoolUserA'])
            ->post('/validator/student-survey/' . $ctx['schoolA']->id . '/toggle')
            ->assertStatus(403);

        // IDOR: School A cannot view, badge-download, or request revision on School B's survey
        $surveyB = Survey::create([
            'school_id' => $ctx['schoolB']->id,
            'year' => date('Y'),
            'total_score' => 90,
            'status' => 'verified',
        ]);

        $this->actingAs($ctx['schoolUserA'])
            ->get('/school/survey/result/' . $surveyB->id)
            ->assertStatus(404);

        $this->actingAs($ctx['schoolUserA'])
            ->get('/school/survey/result/' . $surveyB->id . '/badge')
            ->assertStatus(404);

        $this->actingAs($ctx['schoolUserA'])
            ->post('/school/survey/result/' . $surveyB->id . '/request-revision', ['revision_reason' => 'Test'])
            ->assertStatus(404);
    }

    public function test_self_assessment_draft_validation_and_2_year_badge_workflow(): void
    {
        $ctx = $this->seedUsersAndSchools();
        $q = $this->seedAssessmentQuestions();

        // Start survey
        $this->actingAs($ctx['schoolUserA'])
            ->get('/school/survey/start')
            ->assertRedirect('/school/survey/step/1');

        // Save draft with partial answer + forged question/option ID (should be safely ignored)
        $this->actingAs($ctx['schoolUserA'])
            ->post('/school/survey/process/1', [
                'action' => 'save_draft',
                'answers' => [
                    $q['q1']->id => $q['q1Opt5']->id,
                    99999 => 99999,
                ],
            ])
            ->assertRedirect('/school/dashboard');

        $survey = Survey::where('school_id', $ctx['schoolA']->id)->firstOrFail();
        $this->assertEquals('draft', $survey->status);

        // Incomplete submit_final must be blocked
        $this->actingAs($ctx['schoolUserA'])
            ->post('/school/survey/process/1', [
                'action' => 'submit_final',
                'answers' => [$q['q1']->id => $q['q1Opt5']->id],
            ])
            ->assertRedirect('/school/survey/step/1');

        $survey->refresh();
        $this->assertEquals('draft', $survey->status);

        // Complete step 2 with 0-point option -> score should be (5+0)/(5+5)*100 = 50.0
        $this->actingAs($ctx['schoolUserA'])
            ->post('/school/survey/process/2', [
                'action' => 'submit_final',
                'answers' => [$q['q2']->id => $q['q2Opt0']->id],
            ])
            ->assertRedirect('/school/dashboard');

        $survey->refresh();
        $this->assertEquals('submitted', $survey->status);
        $this->assertEquals(50.0, (float) $survey->total_score);

        // Validator updates Q2 to 5-point option with note and approves -> score = 100.0, 2-year expires_at
        $this->actingAs($ctx['validator'])
            ->post('/validator/survey/verify/' . $survey->id, [
                'action' => 'approve',
                'validation' => [
                    $q['q1']->id => ['answer_id' => $q['q1Opt5']->id, 'note' => ''],
                    $q['q2']->id => ['answer_id' => $q['q2Opt5']->id, 'note' => 'Sudah lengkap'],
                ],
            ])
            ->assertRedirect('/validator/dashboard');

        $survey->refresh();
        $this->assertEquals('verified', $survey->status);
        $this->assertEquals(100.0, (float) $survey->total_score);
        $this->assertNotNull($survey->verified_at);
        $this->assertNotNull($survey->expires_at);
        $this->assertTrue($survey->has_digital_badge);

        // School can download SVG badge
        $this->actingAs($ctx['schoolUserA'])
            ->get('/school/survey/result/' . $survey->id . '/badge')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/svg+xml; charset=UTF-8');

        // School requests revision -> validator approves -> survey reopened
        $this->actingAs($ctx['schoolUserA'])
            ->post('/school/survey/result/' . $survey->id . '/request-revision', [
                'revision_reason' => 'Perlu perbaikan bukti perangkat.',
            ])
            ->assertRedirect();

        $survey->refresh();
        $this->assertEquals('pending', $survey->revision_status);

        $this->actingAs($ctx['validator'])
            ->post('/validator/survey/revision/' . $survey->id . '/approve')
            ->assertRedirect('/validator/dashboard');

        $survey->refresh();
        $this->assertEquals('rejected', $survey->status);
        $this->assertEquals('approved', $survey->revision_status);
    }

    public function test_ranking_thresholds_and_composite_70_30_scoring(): void
    {
        $ctx = $this->seedUsersAndSchools();
        $school = $ctx['schoolA'];

        // Verify decimal thresholds matching Excel Simulasi!C43
        $s = new Survey(['total_score' => 85.5]);
        $this->assertEquals('Sekolah Unggul Digital', $s->rank_label);
        $s->total_score = 75.5;
        $this->assertEquals('Sekolah Maju', $s->rank_label);
        $s->total_score = 50.5;
        $this->assertEquals('Sekolah Berkembang', $s->rank_label);
        $s->total_score = 30.0;
        $this->assertEquals('Sekolah Pemula', $s->rank_label);
        $s->total_score = 29.9;
        $this->assertEquals('Sekolah Binaan', $s->rank_label);

        // Verified self-assessment = 80.0
        Survey::create([
            'school_id' => $school->id,
            'year' => date('Y'),
            'total_score' => 80.0,
            'status' => 'verified',
        ]);

        // Less than 10 student responses -> current_score must stay 0
        for ($i = 1; $i <= 9; $i++) {
            StudentSurveyResponse::create([
                'school_id' => $school->id,
                'student_name' => 'Siswa ' . $i,
                'class_grade' => 'Kelas 8 SMP',
                'score' => 100.0,
                'device_token' => 'tok-' . $i,
            ]);
        }
        $school->recalculateOverallScore();
        $this->assertEquals(0.0, (float) $school->current_score);

        // 10th student response -> 0.70*80 + 0.30*100 = 86.0
        StudentSurveyResponse::create([
            'school_id' => $school->id,
            'student_name' => 'Siswa 10',
            'class_grade' => 'Kelas 8 SMP',
            'score' => 100.0,
            'device_token' => 'tok-10',
        ]);
        $school->recalculateOverallScore();
        $this->assertEquals(86.0, (float) $school->current_score);
        $this->assertEquals('Sekolah Unggul Digital', $school->rank_label);
    }

    public function test_admin_users_and_validator_student_survey_controls(): void
    {
        $ctx = $this->seedUsersAndSchools();

        $this->actingAs($ctx['admin'])
            ->get('/admin/users')
            ->assertStatus(200)
            ->assertSee('SMPN 1 Test')
            ->assertSee('Validator');

        $this->actingAs($ctx['validator'])
            ->get('/validator/dashboard')
            ->assertStatus(200)
            ->assertSee('Generator Survei Siswa Sekolah');

        $oldCode = $ctx['schoolA']->survey_code;
        $this->actingAs($ctx['validator'])
            ->post('/validator/student-survey/' . $ctx['schoolA']->id . '/regenerate')
            ->assertRedirect();

        $ctx['schoolA']->refresh();
        $this->assertNotEquals($oldCode, $ctx['schoolA']->survey_code);
    }
}
