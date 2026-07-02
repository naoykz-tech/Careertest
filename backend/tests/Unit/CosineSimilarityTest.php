<?php

namespace Tests\Unit;

use App\Services\DiagnosisService;
use PHPUnit\Framework\TestCase;

class CosineSimilarityTest extends TestCase
{
    private DiagnosisService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DiagnosisService();
    }

    public function test_identical_vectors_return_one(): void
    {
        $v = [3, 1, 4, 1, 5];
        $this->assertEqualsWithDelta(1.0, $this->service->cosineSimilarity($v, $v), 1e-9);
    }

    public function test_orthogonal_vectors_return_zero(): void
    {
        $this->assertEqualsWithDelta(
            0.0,
            $this->service->cosineSimilarity([1, 0, 0, 0, 0], [0, 1, 0, 0, 0]),
            1e-9
        );
    }

    public function test_zero_vector_returns_zero(): void
    {
        $this->assertSame(0.0, $this->service->cosineSimilarity([0, 0, 0, 0, 0], [1, 2, 3, 4, 5]));
    }

    public function test_scaled_vector_is_treated_as_identical(): void
    {
        // 大きさが違っても「形」が同じなら類似度は1（コサイン類似度の性質）
        $this->assertEqualsWithDelta(
            1.0,
            $this->service->cosineSimilarity([1, 2, 3, 4, 5], [2, 4, 6, 8, 10]),
            1e-9
        );
    }
}
