<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_subject', function (Blueprint $table) {
            $table->unsignedInteger('book_id');
            $table->unsignedInteger('subject_id');
            $table->primary(['book_id', 'subject_id']);
            $table->index('subject_id');
            $table->foreign('book_id')->references('id')->on('books')->cascadeOnDelete();
            $table->foreign('subject_id')->references('id')->on('subjects')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_subject');
    }
};
