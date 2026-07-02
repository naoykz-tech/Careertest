<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Occupation extends Model
{
    protected $fillable = [
        'name', 'description',
        'communication', 'persistence', 'action', 'solving', 'cooperation',
    ];

    protected $casts = [
        'communication' => 'integer',
        'persistence' => 'integer',
        'action' => 'integer',
        'solving' => 'integer',
        'cooperation' => 'integer',
    ];

    /** 理想プロフィールを [communication, persistence, action, solving, cooperation] の配列で返す */
    public function vector(): array
    {
        return array_map(fn ($key) => $this->{$key}, Choice::PARAM_KEYS);
    }
}
