<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('industries', function (Blueprint $table) {
            $table->id();
            $table->ulid('uid')->unique();

            $table->string('icon')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('icon_class')->nullable();
            $table->text('description')->nullable();

            $table->integer('sort_order')->nullable()->default(0);
            $table->boolean('active')->default(true);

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

    public function down(): void
    {
        Schema::dropIfExists('industries');
    }
};
