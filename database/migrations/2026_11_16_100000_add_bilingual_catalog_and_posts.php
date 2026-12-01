<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('provider')->default('mis')->index();
            $table->string('name_my')->nullable();
            $table->text('summary_my')->nullable();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->string('provider')->default('mis')->index();
            $table->string('name_my')->nullable();
            $table->text('summary_my')->nullable();
            $table->decimal('price_amount', 8, 2)->nullable();
            $table->string('price_currency', 3)->nullable();
            $table->unsignedSmallInteger('lessons')->nullable();
            $table->decimal('duration_hours', 4, 1)->nullable();
            $table->string('source_url')->nullable();
        });

        Schema::table('pathways', function (Blueprint $table) {
            $table->string('name_my')->nullable();
            $table->string('duration_my')->nullable();
            $table->string('certification_my')->nullable();
            $table->text('summary_my')->nullable();
            $table->text('highlight_my')->nullable();
        });

        Schema::table('training_formats', function (Blueprint $table) {
            $table->string('name_my')->nullable();
            $table->text('summary_my')->nullable();
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->string('question_my')->nullable();
            $table->text('answer_my')->nullable();
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('locale', 2)->default('en');
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('title_my');
            $table->text('excerpt');
            $table->text('excerpt_my');
            $table->longText('body');
            $table->longText('body_my');
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn('locale');
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn(['question_my', 'answer_my']);
        });

        Schema::table('training_formats', function (Blueprint $table) {
            $table->dropColumn(['name_my', 'summary_my']);
        });

        Schema::table('pathways', function (Blueprint $table) {
            $table->dropColumn(['name_my', 'duration_my', 'certification_my', 'summary_my', 'highlight_my']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['provider', 'name_my', 'summary_my', 'price_amount', 'price_currency', 'lessons', 'duration_hours', 'source_url']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['provider', 'name_my', 'summary_my']);
        });
    }
};
