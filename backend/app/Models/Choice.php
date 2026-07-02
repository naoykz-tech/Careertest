<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Choice extends Model
{
    /** 5パラメータのキー */
    public const PARAM_KEYS = ['communication', 'persistence', 'action', 'solving', 'cooperation'];

    protected $fillable = [
        'question_id', 'body', 'display_order',
        'communication', 'persistence', 'action', 'solving', 'cooperation',
    ];

    protected $casts = [
        'communication' => 'integer',
        'persistence' => 'integer',
        'action' => 'integer',
        'solving' => 'integer',
        'cooperation' => 'integer',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
