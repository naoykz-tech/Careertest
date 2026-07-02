<?php

namespace App\Http\Requests;

use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;

class DiagnoseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $questionCount = Question::count();

        return [
            'choiceIds' => ['required', 'array', "size:{$questionCount}"],
            'choiceIds.*' => ['required', 'integer', 'distinct', 'exists:choices,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'choiceIds.size' => 'すべての質問に回答してください。',
            'choiceIds.*.exists' => '不正な選択肢が含まれています。',
        ];
    }

    /**
     * @return array<int>
     */
    public function choiceIds(): array
    {
        return array_map('intval', $this->input('choiceIds'));
    }
}
