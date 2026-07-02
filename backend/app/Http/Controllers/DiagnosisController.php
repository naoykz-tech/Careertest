<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiagnoseRequest;
use App\Http\Resources\QuestionResource;
use App\Models\Question;
use App\Services\DiagnosisService;
use Illuminate\Http\JsonResponse;

class DiagnosisController extends Controller
{
    public function __construct(private readonly DiagnosisService $service)
    {
    }

    /** GET /api/questions — 10問と各選択肢を返す */
    public function questions(): JsonResponse
    {
        $questions = Question::with('choices')
            ->orderBy('display_order')
            ->get();

        return QuestionResource::collection($questions)->response();
    }

    /** POST /api/diagnose — 回答から5パラメータと判定職種を返す */
    public function diagnose(DiagnoseRequest $request): JsonResponse
    {
        $result = $this->service->diagnose($request->choiceIds());

        return response()->json([
            'params' => $result['params'],
            'occupation' => [
                'name' => $result['occupation']->name,
                'description' => $result['occupation']->description,
            ],
        ]);
    }
}
