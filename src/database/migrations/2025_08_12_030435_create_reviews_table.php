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
        Schema::create('reviews', function (Blueprint $table) {
            $table->string('review_id')->primary();

            $table->string('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();

            $table->string('movie_id');
            $table->foreign('movie_id')->references('movie_id')->on('movies')->cascadeOnDelete();

            $table->unsignedTinyInteger('rating')->nullable();
            $table->date('review_date')->nullable();
            $table->unsignedInteger('helpful_votes')->nullable();
            $table->unsignedInteger('total_votes')->nullable();

            $table->string('device_type')->nullable();
            $table->boolean('is_verified_watch')->default(false);
            $table->text('review_text')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
