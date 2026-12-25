<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->text('comment');
            $table->tinyInteger('score');
            $table->char('status', 1);
            $table->foreignId('event_id')->constrained()->onUpdate('restrict')->onDelete('restrict');
            $table->foreignId('user_id')->constrained()->onUpdate('restrict')->onDelete('restrict');
            $table->unique(['event_id', 'user_id']);
            $table->timestamp('created_at')->unique();
            $table->timestamp('updated_at')->nullable();
        });

        DB::statement('
            CREATE TRIGGER update_scores_after_insert_comments
            AFTER INSERT ON comments
            FOR EACH ROW
            BEGIN
                IF (NEW.status = "y") THEN
                    UPDATE events
                    SET totalScore = totalScore + IFNULL(NEW.score, 0),
                        countScore = countScore + 1,
                        updated_at = NOW()
                    WHERE id = NEW.event_id;
                END IF;
            END;
        ');

        DB::statement('
            CREATE TRIGGER update_scores_after_update_comments
            AFTER UPDATE ON comments
            FOR EACH ROW
            BEGIN
                IF (OLD.status = "y") AND (NEW.status = "y") THEN
                    UPDATE events
                    SET totalScore = totalScore + IFNULL(NEW.score, 0) - IFNULL(OLD.score, 0),
                        updated_at = NOW()
                    WHERE id = NEW.event_id;
                ELSEIF (OLD.status = "n") AND (NEW.status = "y") THEN
                    UPDATE events
                    SET totalScore = totalScore + IFNULL(NEW.score, 0),
                        countScore = countScore + 1,
                        updated_at = NOW()
                    WHERE id = NEW.event_id;
                ELSEIF (OLD.status = "y") AND (NEW.status = "n") THEN
                    UPDATE events
                    SET totalScore = totalScore - IFNULL(OLD.score, 0),
                        countScore = countScore - 1,
                        updated_at = NOW()
                    WHERE id = NEW.event_id;
                END IF;
            END;
        ');

        DB::statement('
            CREATE TRIGGER update_scores_after_delete_comments
            AFTER DELETE ON comments
            FOR EACH ROW
            BEGIN
                IF (OLD.status = "y") THEN
                    UPDATE events
                    SET totalScore = totalScore - IFNULL(OLD.score, 0),
                        countScore = countScore - 1,
                        updated_at = NOW()
                    WHERE id = OLD.event_id;
                END IF;
            END;
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS update_scores_after_insert_comments');
        DB::statement('DROP TRIGGER IF EXISTS update_scores_after_update_comments');
        DB::statement('DROP TRIGGER IF EXISTS update_scores_after_delete_comments');
        Schema::dropIfExists('comments');
    }
};
