<?php

namespace App\Services;

use App\Models\Choice;
use App\Models\Diagnosis;
use App\Models\Occupation;
use Illuminate\Support\Collection;

class DiagnosisService
{
    /**
     * 選択された選択肢から5パラメータ合計を求め、最も近い職種を判定する。
     *
     * @param  array<int>  $choiceIds  回答された選択肢IDの配列（10件）
     * @return array{params: array<string,int>, occupation: Occupation}
     */
    public function diagnose(array $choiceIds): array
    {
        $choices = Choice::whereIn('id', $choiceIds)->get();

        $params = $this->sumParams($choices);
        $occupation = $this->bestMatch($params);

        Diagnosis::create([
            'occupation_id' => $occupation->id,
            'params' => $params,
        ]);

        return ['params' => $params, 'occupation' => $occupation];
    }

    /**
     * 選択肢群のパラメータをキーごとに合計する。
     *
     * @param  Collection<int,Choice>  $choices
     * @return array<string,int>
     */
    public function sumParams(Collection $choices): array
    {
        $params = array_fill_keys(Choice::PARAM_KEYS, 0);

        foreach ($choices as $choice) {
            foreach (Choice::PARAM_KEYS as $key) {
                $params[$key] += $choice->{$key};
            }
        }

        return $params;
    }

    /**
     * ユーザーベクトルとのコサイン類似度が最も高い職種を返す。
     * 同値の場合は職種ID昇順で先勝ち（安定判定）。
     *
     * @param  array<string,int>  $params
     */
    public function bestMatch(array $params): Occupation
    {
        $userVector = array_values($params);

        return Occupation::orderBy('id')
            ->get()
            ->sortByDesc(fn (Occupation $o) => $this->cosineSimilarity($userVector, $o->vector()))
            ->first();
    }

    /**
     * 2つのベクトルのコサイン類似度を返す。いずれかがゼロベクトルなら 0。
     *
     * @param  array<int>  $a
     * @param  array<int>  $b
     */
    public function cosineSimilarity(array $a, array $b): float
    {
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach ($a as $i => $valA) {
            $valB = $b[$i];
            $dot += $valA * $valB;
            $normA += $valA * $valA;
            $normB += $valB * $valB;
        }

        if ($normA == 0.0 || $normB == 0.0) {
            return 0.0;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }
}
