<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasIndex('likes', ['post_id', 'user_id'], 'unique')) {
            Schema::table('likes', fn (Blueprint $t) => $t->unique(['post_id', 'user_id'], 'likes_post_user_unique'));
        }
        if (! Schema::hasIndex('community_user', ['user_id', 'community_id'], 'unique')) {
            Schema::table('community_user', fn (Blueprint $t) => $t->unique(['user_id', 'community_id'], 'community_user_unique'));
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('likes', 'likes_post_user_unique')) {
            Schema::table('likes', fn (Blueprint $t) => $t->dropUnique('likes_post_user_unique'));
        }
        if (Schema::hasIndex('community_user', 'community_user_unique')) {
            Schema::table('community_user', fn (Blueprint $t) => $t->dropUnique('community_user_unique'));
        }
    }
};
