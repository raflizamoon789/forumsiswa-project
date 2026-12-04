<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function isMysql(): bool
    {
        return in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
    }

    private function triggers(): array
    {
        return [

            // T1: audit saat laporan menjadi resolved (juga untuk bulk update tiap baris)
            'trg_reports_after_resolve' => <<<'SQL'
CREATE TRIGGER trg_reports_after_resolve
AFTER UPDATE ON reports FOR EACH ROW
BEGIN
    IF NEW.status = 'resolved' AND OLD.status <> 'resolved' THEN
        INSERT INTO audit_logs (event, entity_id, actor_id, payload, created_at)
        VALUES ('report_resolved', NEW.id, COALESCE(NEW.handled_by, @audit_actor),
                JSON_OBJECT('post_id', NEW.post_id, 'reason', NEW.reason, 'action', @audit_action),
                NOW());
    END IF;
END
SQL,

            // T2: snapshot post sebelum dihapus (BEFORE: data OLD masih utuh)
            'trg_posts_before_delete' => <<<'SQL'
CREATE TRIGGER trg_posts_before_delete
BEFORE DELETE ON posts FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (event, entity_id, actor_id, payload, created_at)
    VALUES ('post_deleted', OLD.id, @audit_actor,
            JSON_OBJECT('user_id', OLD.user_id, 'community_id', OLD.community_id,
                        'content', LEFT(OLD.content, 100), 'via', @audit_action),
            NOW());
END
SQL,

            // T3: audit perubahan role
            'trg_users_after_role_change' => <<<'SQL'
CREATE TRIGGER trg_users_after_role_change
AFTER UPDATE ON users FOR EACH ROW
BEGIN
    IF OLD.role <> NEW.role THEN
        INSERT INTO audit_logs (event, entity_id, actor_id, payload, created_at)
        VALUES ('role_changed', NEW.id, @audit_actor,
                JSON_OBJECT('from', OLD.role, 'to', NEW.role), NOW());
    END IF;
END
SQL,

            // T4: guard status laporan
            'trg_reports_before_update_guard' => <<<'SQL'
CREATE TRIGGER trg_reports_before_update_guard
BEFORE UPDATE ON reports FOR EACH ROW
BEGIN
    IF OLD.status = 'resolved' AND NEW.status <> 'resolved' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Laporan yang sudah resolved tidak boleh dikembalikan statusnya.';
    END IF;
    IF NEW.status <> 'pending' AND NEW.handled_by IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Laporan non-pending wajib memiliki handled_by.';
    END IF;
END
SQL,

            // T5: +5 poin untuk post baru
            'trg_posts_after_insert_points' => <<<'SQL'
CREATE TRIGGER trg_posts_after_insert_points
AFTER INSERT ON posts FOR EACH ROW
BEGIN
    INSERT INTO point_logs (user_id, action, points, source_id, created_at)
    VALUES (NEW.user_id, 'post_created', 5, NEW.id, COALESCE(NEW.created_at, NOW()));
    UPDATE users SET points = points + 5 WHERE id = NEW.user_id;
END
SQL,

            // T6: +2 poin untuk komentar baru
            'trg_comments_after_insert_points' => <<<'SQL'
CREATE TRIGGER trg_comments_after_insert_points
AFTER INSERT ON comments FOR EACH ROW
BEGIN
    INSERT INTO point_logs (user_id, action, points, source_id, created_at)
    VALUES (NEW.user_id, 'comment_created', 2, NEW.id, COALESCE(NEW.created_at, NOW()));
    UPDATE users SET points = points + 2 WHERE id = NEW.user_id;
END
SQL,

            // T7: +1 poin ke penulis post saat di-like (like ke post sendiri tidak dihitung)
            'trg_likes_after_insert_points' => <<<'SQL'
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
SQL,

            // T8: unlike membalik 1 poin. Tidak aktif untuk cascade delete (perilaku InnoDB).
            'trg_likes_after_delete_points' => <<<'SQL'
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
SQL,
        ];
    }

    public function up(): void
    {
        if (! $this->isMysql()) {
            return; // mis. SQLite untuk testing: trigger dilewati
        }
        foreach ($this->triggers() as $name => $sql) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$name}");
            DB::unprepared($sql);
        }
    }

    public function down(): void
    {
        if (! $this->isMysql()) {
            return;
        }
        foreach (array_keys($this->triggers()) as $name) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$name}");
        }
    }
};
