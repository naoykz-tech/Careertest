<?php

namespace Database\Seeders;

use App\Models\Occupation;
use Illuminate\Database\Seeder;

class OccupationSeeder extends Seeder
{
    /**
     * 10職種の理想プロフィール。値は questionnaire_points.md と一致させること。
     * プロフィールは [communication, persistence, action, solving, cooperation]。
     */
    public function run(): void
    {
        $occupations = [
            ['営業', '人と関わり、行動力で成果を生み出す仕事', [5, 3, 5, 2, 3]],
            ['エンジニア', '論理的思考と継続力で課題を解決する仕事', [2, 4, 3, 5, 2]],
            ['デザイナー', '発想力と解決力で価値を形にする仕事', [3, 3, 4, 5, 2]],
            ['マネージャー', '人をまとめ、チームの成果を最大化する仕事', [5, 3, 4, 3, 5]],
            ['コンサルタント', '分析力と提案力で課題解決を導く仕事', [4, 3, 4, 5, 3]],
            ['カウンセラー', '傾聴と共感で人を支える仕事', [5, 4, 2, 3, 5]],
            ['企画職', 'アイデアと行動力で新しい価値を生む仕事', [4, 3, 5, 4, 3]],
            ['事務職', '継続力と協調性で組織を支える仕事', [2, 5, 2, 2, 4]],
            ['研究職', '探究心と継続力で専門を深める仕事', [2, 5, 2, 5, 2]],
            ['医療職', '責任感と協調性で人の役に立つ仕事', [4, 5, 3, 3, 5]],
        ];

        foreach ($occupations as [$name, $description, $v]) {
            Occupation::create([
                'name' => $name,
                'description' => $description,
                'communication' => $v[0],
                'persistence' => $v[1],
                'action' => $v[2],
                'solving' => $v[3],
                'cooperation' => $v[4],
            ]);
        }
    }
}
