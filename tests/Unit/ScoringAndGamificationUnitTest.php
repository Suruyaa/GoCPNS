<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Question;
use App\Services\GamificationService;
use App\Services\QuizScoringService;
use App\Services\TryoutService;
use PHPUnit\Framework\TestCase;

class ScoringAndGamificationUnitTest extends TestCase
{
    public function test_combo_multipliers_and_question_xp(): void
    {
        $gamification = new GamificationService();

        $this->assertSame(1.0, $gamification->comboMultiplier(1));
        $this->assertSame(1.0, $gamification->comboMultiplier(2));
        $this->assertSame(1.5, $gamification->comboMultiplier(3));
        $this->assertSame(1.5, $gamification->comboMultiplier(4));
        $this->assertSame(2.0, $gamification->comboMultiplier(5));
        $this->assertSame(2.0, $gamification->comboMultiplier(10));

        $this->assertSame(0, $gamification->calculateQuestionXp(false, 5));
        $this->assertSame(15, $gamification->calculateQuestionXp(true, 1));
        $this->assertSame(23, $gamification->calculateQuestionXp(true, 3));
        $this->assertSame(30, $gamification->calculateQuestionXp(true, 5));
    }

    public function test_passing_grade_bkn_thresholds(): void
    {
        $gamification = new GamificationService();
        $scoring = new QuizScoringService($gamification);
        $tryout = new TryoutService($scoring, $gamification);

        $passExact = $tryout->evaluatePassingGrade(65, 80, 166);
        $this->assertTrue($passExact['passed']);
        $this->assertSame(311, $passExact['total']);

        $failTwk = $tryout->evaluatePassingGrade(64, 100, 200);
        $this->assertFalse($failTwk['passed']);
        $this->assertFalse($failTwk['twk']['passed']);

        $failTiu = $tryout->evaluatePassingGrade(100, 79, 200);
        $this->assertFalse($failTiu['passed']);
        $this->assertFalse($failTiu['tiu']['passed']);

        $failTkp = $tryout->evaluatePassingGrade(100, 120, 165);
        $this->assertFalse($failTkp['passed']);
        $this->assertFalse($failTkp['tkp']['passed']);
    }

    public function test_evaluate_answer_handles_twk_and_tkp(): void
    {
        $gamification = new GamificationService();
        $scoring = new QuizScoringService($gamification);

        $twkCat = new Category(['slug' => 'twk']);
        $twkQ = new Question([
            'correct_option' => 'C',
            'tkp_scores' => null,
        ]);
        $twkQ->setRelation('category', $twkCat);

        $this->assertSame(5, $scoring->evaluateAnswer($twkQ, 'C')['points_awarded']);
        $this->assertTrue($scoring->evaluateAnswer($twkQ, 'c')['is_correct']);
        $this->assertSame(0, $scoring->evaluateAnswer($twkQ, 'A')['points_awarded']);

        $tkpCat = new Category(['slug' => 'tkp']);
        $tkpQ = new Question([
            'correct_option' => null,
            'tkp_scores' => ['A' => 3, 'B' => 5, 'C' => 1, 'D' => 4, 'E' => 2],
        ]);
        $tkpQ->setRelation('category', $tkpCat);

        $this->assertSame(5, $scoring->evaluateAnswer($tkpQ, 'B')['points_awarded']);
        $this->assertTrue($scoring->evaluateAnswer($tkpQ, 'B')['is_correct']);
        $this->assertSame(4, $scoring->evaluateAnswer($tkpQ, 'D')['points_awarded']);
        $this->assertFalse($scoring->evaluateAnswer($tkpQ, 'D')['is_correct']);
        $this->assertSame(1, $scoring->evaluateAnswer($tkpQ, 'C')['points_awarded']);
    }
}
