<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about', function (Blueprint $table) {
            $table->id();
            $table->string('hero_image');
            $table->string('intro_title');
            $table->string('intro_subtitle');
            $table->json('intro_paragraphs');
            $table->string('director_image');
            $table->string('director_image_alt');
            $table->string('director_caption');
            $table->string('mission_heading');
            $table->string('mission_tagline');
            $table->text('mission_description');
            $table->string('mission_image');
            $table->string('vision_title');
            $table->text('vision_content');
            $table->string('vision_icon');
            $table->string('mission_title');
            $table->text('mission_content');
            $table->string('mission_icon');
            $table->string('core_values_title');
            $table->string('core_values_icon');
            $table->text('core_values');
            $table->unsignedInteger('customers_count');
            $table->string('customers_label');
            $table->unsignedInteger('consulted_cases_count');
            $table->string('consulted_cases_label');
            $table->unsignedInteger('practice_areas_count');
            $table->string('practice_areas_label');
            $table->unsignedTinyInteger('satisfaction_rate');
            $table->string('satisfaction_label');
            $table->string('commitment_title');
            $table->json('commitments');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about');
    }
};
