<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lawyers', function (Blueprint $table) {
            $table->renameColumn('role_group', 'group');
            $table->renameColumn('job_title', 'position');
            $table->renameIndex('idx_lawyers_role_group_active_order', 'lawyers_group_is_active_sort_order_index');
        });
    }

    public function down(): void
    {
        Schema::table('lawyers', function (Blueprint $table) {
            $table->renameColumn('group', 'role_group');
            $table->renameColumn('position', 'job_title');
            $table->renameIndex('lawyers_group_is_active_sort_order_index', 'idx_lawyers_role_group_active_order');
        });
    }
};
