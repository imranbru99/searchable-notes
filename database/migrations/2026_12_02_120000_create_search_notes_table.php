<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_notes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('search_words');
            $table->text('body')->nullable();
            $table->boolean('found_ok')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_notes');
    }
};
