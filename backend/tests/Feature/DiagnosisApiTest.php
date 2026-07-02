<?php

namespace Tests\Feature;

use App\Models\Occupation;
use App\Models\Question;
use App\Services\DiagnosisService;
use Database\Seeders\OccupationSeeder;
use Database\Seeders\QuestionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiagnosisApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([QuestionSeeder::class, OccupationSeeder::class]);
    }

    public function test_questions_endpoint_returns_ten_questions_with_choices(): void
    {
        $response = $this->getJson('/api/questions');

        $response->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonStructure([
                'data' => [
                    ['id', 'body', 'choices' => [['id', 'body']]],
                ],
            ]);

        // 配点はレスポンスに含めない（サーバー側でのみ利用）
        $response->assertJsonMissingPath('data.0.choices.0.communication');
    }

    public function test_diagnose_returns_params_and_occupation(): void
    {
        $choiceIds = $this->firstChoiceOfEachQuestion();

        $response = $this->postJson('/api/diagnose', ['choiceIds' => $choiceIds]);

        $response->assertOk()
            ->assertJsonStructure([
                'params' => ['communication', 'persistence', 'action', 'solving', 'cooperation'],
                'occupation' => ['name', 'description'],
            ]);

        $this->assertDatabaseCount('diagnoses', 1);
    }

    public function test_diagnose_requires_all_answers(): void
    {
        $choiceIds = array_slice($this->firstChoiceOfEachQuestion(), 0, 5);

        $this->postJson('/api/diagnose', ['choiceIds' => $choiceIds])
            ->assertStatus(422)
            ->assertJsonValidationErrors('choiceIds');
    }

    public function test_diagnose_rejects_invalid_choice_id(): void
    {
        $choiceIds = $this->firstChoiceOfEachQuestion();
        $choiceIds[0] = 999999; // 存在しないID

        $this->postJson('/api/diagnose', ['choiceIds' => $choiceIds])
            ->assertStatus(422)
            ->assertJsonValidationErrors('choiceIds.0');
    }

    public function test_best_match_picks_occupation_with_matching_profile(): void
    {
        $service = app(DiagnosisService::class);
        $researcher = Occupation::where('name', '研究職')->firstOrFail();

        // 研究職のプロフィールと同じ形のユーザーベクトル → 研究職が選ばれる
        $params = [
            'communication' => 2,
            'persistence' => 5,
            'action' => 2,
            'solving' => 5,
            'cooperation' => 2,
        ];

        $this->assertSame($researcher->id, $service->bestMatch($params)->id);
    }

    /**
     * 各質問の最初の選択肢IDを1つずつ集めて返す（正常系の回答セット）。
     *
     * @return array<int>
     */
    private function firstChoiceOfEachQuestion(): array
    {
        return Question::with('choices')
            ->orderBy('display_order')
            ->get()
            ->map(fn (Question $q) => $q->choices->first()->id)
            ->all();
    }
}
