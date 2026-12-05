<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('chapter_id')->nullable()->constrained('chapters')->nullOnDelete();
            $table->string('category');
            $table->string('title');
            $table->text('body');
            $table->string('image_path')->nullable();
            $table->unsignedInteger('upvotes')->default(0);
            $table->boolean('is_solved')->default(false);
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_flagged')->default(false);
            $table->text('official_reply')->nullable();
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_posts');
    }
};
