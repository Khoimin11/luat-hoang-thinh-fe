<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Đa ngôn ngữ bằng cách nhân dòng:
 *  - lang            : 'vi' | 'en'
 *  - translation_key : UUID chung cho cặp bản VN/EN của cùng một nội dung
 *
 * Dữ liệu hiện có được coi là tiếng Việt.
 * Khóa ngoại kép (id, lang) đảm bảo bài EN chỉ trỏ tới danh mục EN.
 */
return new class extends Migration
{
    /** Bảng có nội dung cần dịch. */
    private array $tables = [
        'practice_area_groups',
        'practice_areas',
        'news_categories',
        'posts',
        'about',
        'lawyers',
    ];

    /** Bảng có slug: unique(slug) -> unique(lang, slug). Giá trị là tên unique cũ. */
    private array $slugUniques = [
        'practice_area_groups' => 'practice_area_groups_slug_unique',
        'practice_areas'       => 'practice_areas_slug_unique',
        'news_categories'      => 'post_categories_slug_unique',
        'posts'                => 'posts_slug_unique',
    ];

    /** Bảng làm đích cho khóa ngoại kép (id, lang). */
    private array $fkTargets = [
        'practice_area_groups',
        'practice_areas',
        'news_categories',
    ];

    public function up(): void
    {
        // 1) Thêm cột và gán translation_key cho dữ liệu tiếng Việt hiện có
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->char('lang', 2)->default('vi')->after('id');
                $t->char('translation_key', 36)->nullable()->after('lang');
            });

            DB::table($table)->update(['translation_key' => DB::raw('UUID()')]);

            Schema::table($table, function (Blueprint $t) {
                $t->char('translation_key', 36)->change(); // NOT NULL
            });
        }

        // 2) Ràng buộc unique
        foreach ($this->slugUniques as $table => $oldUnique) {
            Schema::table($table, function (Blueprint $t) use ($oldUnique) {
                $t->dropUnique($oldUnique);
                $t->unique(['lang', 'slug']);
            });
        }

        foreach ($this->tables as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->unique(['translation_key', 'lang']));
        }

        foreach ($this->fkTargets as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->unique(['id', 'lang']));
        }

        // 3) Khóa ngoại kép
        Schema::table('practice_areas', function (Blueprint $t) {
            $t->dropForeign('practice_areas_practice_area_group_id_foreign');
            $t->foreign(['practice_area_group_id', 'lang'], 'practice_areas_group_lang_foreign')
                ->references(['id', 'lang'])->on('practice_area_groups')->restrictOnDelete();
        });

        Schema::table('posts', function (Blueprint $t) {
            $t->dropForeign('posts_practice_area_id_foreign');
            $t->dropForeign('posts_news_category_id_foreign');

            $t->foreign(['practice_area_id', 'lang'], 'posts_practice_area_lang_foreign')
                ->references(['id', 'lang'])->on('practice_areas')->restrictOnDelete();
            $t->foreign(['news_category_id', 'lang'], 'posts_news_category_lang_foreign')
                ->references(['id', 'lang'])->on('news_categories')->restrictOnDelete();

            // Danh sách bài theo ngôn ngữ + trạng thái + ngày đăng
            $t->dropIndex('posts_status_published_at_index');
            $t->index(['lang', 'status', 'published_at']);
        });

        // 4) lawyers: thêm lang vào index liệt kê
        Schema::table('lawyers', function (Blueprint $t) {
            $t->dropIndex('lawyers_group_is_active_sort_order_index');
            $t->index(['lang', 'group', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        // Rollback chỉ an toàn khi chưa có dòng tiếng Anh (slug sẽ unique lại theo một cột)
        foreach ($this->tables as $table) {
            if (DB::table($table)->where('lang', '<>', 'vi')->exists()) {
                throw new RuntimeException("Bảng {$table} còn dòng tiếng Anh, hãy sao lưu và xóa trước khi rollback.");
            }
        }

        Schema::table('lawyers', function (Blueprint $t) {
            $t->dropIndex('lawyers_lang_group_is_active_sort_order_index');
            $t->index(['group', 'is_active', 'sort_order'], 'lawyers_group_is_active_sort_order_index');
        });

        Schema::table('posts', function (Blueprint $t) {
            $t->dropForeign('posts_practice_area_lang_foreign');
            $t->dropForeign('posts_news_category_lang_foreign');
            $t->dropIndex('posts_lang_status_published_at_index');
            $t->index(['status', 'published_at'], 'posts_status_published_at_index');

            $t->foreign('practice_area_id', 'posts_practice_area_id_foreign')
                ->references('id')->on('practice_areas')->restrictOnDelete();
            $t->foreign('news_category_id', 'posts_news_category_id_foreign')
                ->references('id')->on('news_categories')->restrictOnDelete();
        });

        Schema::table('practice_areas', function (Blueprint $t) {
            $t->dropForeign('practice_areas_group_lang_foreign');
            $t->foreign('practice_area_group_id', 'practice_areas_practice_area_group_id_foreign')
                ->references('id')->on('practice_area_groups')->restrictOnDelete();
        });

        foreach ($this->fkTargets as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropUnique(['id', 'lang']));
        }

        foreach ($this->tables as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropUnique(['translation_key', 'lang']));
        }

        foreach ($this->slugUniques as $table => $oldUnique) {
            Schema::table($table, function (Blueprint $t) use ($oldUnique) {
                $t->dropUnique(['lang', 'slug']);
                $t->unique('slug', $oldUnique);
            });
        }

        foreach ($this->tables as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(['lang', 'translation_key']));
        }
    }
};