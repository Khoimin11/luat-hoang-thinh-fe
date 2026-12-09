<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('post_practice_area')->select('post_id')->groupBy('post_id')->havingRaw('COUNT(*) > 1')->exists()) {
            throw new RuntimeException('Cần chọn một lĩnh vực chính cho mỗi bài trước khi chuyển.');
        }
        foreach (['post_categories' => 'description', 'lawyers' => 'bio'] as $table => $column) {
            if (DB::table($table)->whereNotNull($column)->where($column, '!=', '')->exists()) {
                throw new RuntimeException("Cột {$table}.{$column} có dữ liệu; cần giữ lại hoặc sao lưu riêng.");
            }
        }
        if (DB::table('consultations')->whereNull('phone')->exists()) {
            throw new RuntimeException('Cần bổ sung số điện thoại còn trống trước khi chuyển.');
        }

        Schema::rename('post_categories', 'news_categories');
        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId('practice_area_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('news_category_id')->nullable()->constrained()->restrictOnDelete();
            $table->index(['practice_area_id', 'status', 'published_at']);
            $table->index(['news_category_id', 'status', 'published_at']);
        });

        DB::transaction(function () {
            $areas = DB::table('post_practice_area')->pluck('practice_area_id', 'post_id');
            foreach (DB::table('posts')->lockForUpdate()->get() as $post) {
                DB::table('posts')->where('id', $post->id)->update([
                    'practice_area_id' => $areas->get($post->id),
                    'news_category_id' => $areas->has($post->id) ? null : $post->post_category_id,
                ]);
            }
            $invalid = DB::table('posts')->where(function ($query) {
                $query->whereNull('practice_area_id')->whereNull('news_category_id');
            })->orWhere(function ($query) {
                $query->whereNotNull('practice_area_id')->whereNotNull('news_category_id');
            })->exists();
            if ($invalid) {
                throw new RuntimeException('Có bài chưa được phân loại đúng một mục cha.');
            }
        });

        DB::statement('ALTER TABLE posts ADD CONSTRAINT chk_posts_exactly_one_parent CHECK (
            (practice_area_id IS NOT NULL AND news_category_id IS NULL)
            OR (practice_area_id IS NULL AND news_category_id IS NOT NULL)
        )');

        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['post_category_id']);
            $table->dropIndex(['post_category_id', 'status', 'published_at']);
            $table->dropColumn('post_category_id');
        });
        Schema::drop('post_practice_area');
        Schema::table('news_categories', fn (Blueprint $table) => $table->dropColumn('description'));
        Schema::table('lawyers', function (Blueprint $table) {
            $table->renameColumn('group', 'role_group');
            $table->renameColumn('position', 'job_title');
            $table->dropColumn('bio');
            $table->renameIndex('lawyers_group_is_active_sort_order_index', 'idx_lawyers_role_group_active_order');
        });
        Schema::table('consultations', fn (Blueprint $table) => $table->string('phone', 16)->nullable(false)->change());
    }

    public function down(): void
    {
        // Việc phân loại một mục cha không giữ toàn bộ liên kết cũ; dùng bản SQL để khôi phục chính xác.
        throw new RuntimeException('Khôi phục bản sao lưu trong storage/app/private/backups để quay lại dữ liệu trước chuyển đổi.');
    }
};
