<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('occupations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            // 理想プロフィール（相対的な強み 1〜5）
            $table->unsignedSmallInteger('communication');
            $table->unsignedSmallInteger('persistence');
            $table->unsignedSmallInteger('action');
            $table->unsignedSmallInteger('solving');
            $table->unsignedSmallInteger('cooperation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('occupations');
    }
};
