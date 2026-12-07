<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Optimasi performa database:
// - Buang kolom mati `chapters.region` (tidak pernah dibaca aplikasi).
// - Ganti index `membership_cards.card_number` yang tak terpakai dengan
//   index `member_id` (lookup kartu selalu per member).
// - Index FK/kolom yang dipakai filter & sort di query aplikasi, sehingga
//   listing per chapter, panel approval, dan counter komentar tidak full-scan.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chapters', function (Blueprint $table) {
            $table->dropColumn('region');
        });

        Schema::table('membership_cards', function (Blueprint $table) {
            $table->dropIndex(['card_number']);
            $table->index('member_id');
        });

        Schema::table('members', function (Blueprint $table) {
            $table->index('chapter_id');
        });

        Schema::table('join_requests', function (Blueprint $table) {
            $table->index('chapter_id');
            $table->index(['status', 'submitted_at']);
        });

        Schema::table('registration_payments', function (Blueprint $table) {
            $table->index(['member_id', 'status']);
            $table->index(['status', 'created_at']);
        });

        Schema::table('renewal_requests', function (Blueprint $table) {
            $table->index(['member_id', 'status']);
            $table->index(['status', 'created_at']);
        });

        Schema::table('member_notices', function (Blueprint $table) {
            $table->index('user_id');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->index('chapter_id');
            $table->index(['is_published', 'event_date']);
        });

        Schema::table('forum_posts', function (Blueprint $table) {
            $table->index('chapter_id');
            $table->index('upvotes');
        });

        Schema::table('forum_comments', function (Blueprint $table) {
            $table->index('forum_post_id');
            $table->index('parent_id');
        });
    }

    public function down(): void
    {
        Schema::table('forum_comments', function (Blueprint $table) {
            $table->dropIndex(['forum_post_id']);
            $table->dropIndex(['parent_id']);
        });

        Schema::table('forum_posts', function (Blueprint $table) {
            $table->dropIndex(['chapter_id']);
            $table->dropIndex(['upvotes']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['chapter_id']);
            $table->dropIndex(['is_published', 'event_date']);
        });

        Schema::table('member_notices', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
        });

        Schema::table('renewal_requests', function (Blueprint $table) {
            $table->dropIndex(['member_id', 'status']);
            $table->dropIndex(['status', 'created_at']);
        });

        Schema::table('registration_payments', function (Blueprint $table) {
            $table->dropIndex(['member_id', 'status']);
            $table->dropIndex(['status', 'created_at']);
        });

        Schema::table('join_requests', function (Blueprint $table) {
            $table->dropIndex(['chapter_id']);
            $table->dropIndex(['status', 'submitted_at']);
        });

        Schema::table('members', function (Blueprint $table) {
            $table->dropIndex(['chapter_id']);
        });

        Schema::table('membership_cards', function (Blueprint $table) {
            $table->dropIndex(['member_id']);
            $table->index('card_number');
        });

        Schema::table('chapters', function (Blueprint $table) {
            $table->string('region')->nullable();
        });
    }
};
