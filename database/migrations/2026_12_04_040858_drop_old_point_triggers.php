<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function isMysql(): bool
    {
        return in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
    }

    public function up(): void
    {
        if (! $this->isMysql()) {
            return;
        }

        foreach ([
            'trg_posts_after_insert_points',
            'trg_comments_after_insert_points',
            'trg_likes_after_insert_points',
            'trg_likes_after_delete_points',
        ] as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$trigger}");
        }
    }

    public function down(): void
    {
        if (! $this->isMysql()) {
            return;
        }

        DB::unprepared("DROP TRIGGER IF EXISTS trg_posts_after_insert_points");
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_posts_after_insert_points
AFTER INSERT ON posts FOR EACH ROW
BEGIN
    INSERT INTO point_logs (user_id, action, points, source_id, created_at)
    VALUES (NEW.user_id, 'post_created', 5, NEW.id, COALESCE(NEW.created_at, NOW()));
    UPDATE users SET points = points + 5 WHERE id = NEW.user_id;
END
SQL);

        DB::unprepared("DROP TRIGGER IF EXISTS trg_comments_after_insert_points");
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_comments_after_insert_points
AFTER INSERT ON comments FOR EACH ROW
BEGIN
    INSERT INTO point_logs (user_id, action, points, source_id, created_at)
    VALUES (NEW.user_id, 'comment_created', 2, NEW.id, COALESCE(NEW.created_at, NOW()));
    UPDATE users SET points = points + 2 WHERE id = NEW.user_id;
END
SQL);

        DB::unprepared("DROP TRIGGER IF EXISTS trg_likes_after_insert_points");
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_likes_after_insert_points
AFTER INSERT ON likes FOR EACH ROW
BEGIN
    DECLARE v_author BIGINT UNSIGNED DEFAULT NULL;
    SELECT user_id INTO v_author FROM posts WHERE id = NEW.post_id;
    IF v_author IS NOT NULL AND v_author <> NEW.user_id THEN
        INSERT INTO point_logs (user_id, action, points, source_id, created_at)
        VALUES (v_author, 'like_received', 1, NEW.post_id, COALESCE(NEW.created_at, NOW()));
        UPDATE users SET points = points + 1 WHERE id = v_author;
    END IF;
END
SQL);

        DB::unprepared("DROP TRIGGER IF EXISTS trg_likes_after_delete_points");
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_likes_after_delete_points
AFTER DELETE ON likes FOR EACH ROW
BEGIN
    DECLARE v_author BIGINT UNSIGNED DEFAULT NULL;
    SELECT user_id INTO v_author FROM posts WHERE id = OLD.post_id;
    IF v_author IS NOT NULL AND v_author <> OLD.user_id THEN
        INSERT INTO point_logs (user_id, action, points, source_id, created_at)
        VALUES (v_author, 'like_revoked', -1, OLD.post_id, NOW());
        UPDATE users SET points = points - 1 WHERE id = v_author;
    END IF;
END
SQL);
    }
};
