<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->ulid('uid')->unique();

            $table->text('icon')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('version')->nullable();
            $table->string('icon_class')->nullable();
            $table->decimal('price', 10, 2)->default(0.00);

            $table->text('excerpt')->nullable();
            $table->text('description')->nullable();

            $table->string('website_url')->nullable();
            $table->string('documentation_url')->nullable();
            $table->string('support_url')->nullable();

            $table->string('linkedin_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('tiktok_url')->nullable();

            $table->integer('sort_order')->nullable()->default(0);
            $table->boolean('active')->default(true);
            $table->boolean('optional')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
