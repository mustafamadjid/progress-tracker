<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_paths', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 160)->unique();
            $table->text('description')->nullable();
            $table->string('difficulty', 30);
            $table->integer('estimated_minutes')->default(0);
            $table->string('status', 20)->default('published');
            $table->integer('version')->default(1);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });

        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_path_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('slug', 160);
            $table->text('description')->nullable();
            $table->json('objectives')->nullable();
            $table->integer('position');
            $table->integer('estimated_minutes')->default(0);
            $table->foreignId('prerequisite_level_id')->nullable()->constrained('levels')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['learning_path_id', 'slug']);
            $table->unique(['learning_path_id', 'position']);
            $table->index('learning_path_id');
        });

        Schema::create('roadmap_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('slug', 190);
            $table->string('item_type', 30);
            $table->text('description')->nullable();
            $table->json('content')->nullable();
            $table->integer('position');
            $table->integer('estimated_minutes')->default(0);
            $table->decimal('weight', 8, 2)->default(1);
            $table->boolean('is_required')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['level_id', 'slug']);
            $table->unique(['level_id', 'position']);
            $table->index('level_id');
        });

        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('roadmap_item_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->text('url');
            $table->string('provider', 100)->nullable();
            $table->string('resource_type', 30);
            $table->string('language', 10)->default('en');
            $table->boolean('is_free')->default(true);
            $table->integer('duration_minutes')->nullable();
            $table->text('description')->nullable();
            $table->integer('position');
            $table->timestamps();

            $table->unique(['roadmap_item_id', 'position']);
            $table->index('roadmap_item_id');
        });

        Schema::create('roadmap_item_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('roadmap_item_id')->constrained('roadmap_items')->cascadeOnDelete();
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique('roadmap_item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roadmap_item_progress');
        Schema::dropIfExists('resources');
        Schema::dropIfExists('roadmap_items');
        Schema::dropIfExists('levels');
        Schema::dropIfExists('learning_paths');
    }
};