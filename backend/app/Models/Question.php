<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = ['body', 'display_order'];

    public function choices(): HasMany
    {
        return $this->hasMany(Choice::class)->orderBy('display_order');
    }
}
