<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('author_name', 120);
            $table->string('author_email', 190);
            $table->string('order_id', 80)->nullable();
            $table->string('category', 40); // product | consultation | overall
            $table->unsignedTinyInteger('rating');
            $table->text('body');
            $table->foreignId('photo_media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignId('doctor_profile_id')->nullable()->constrained('doctor_profiles')->nullOnDelete();
            $table->unsignedTinyInteger('consultation_rating')->nullable();
            $table->string('understanding_satisfaction', 40)->nullable();
            $table->string('explanation_clarity', 40)->nullable();
            $table->string('behaviour_communication', 80)->nullable();
            $table->string('consult_again', 40)->nullable();
            $table->text('doctor_experience')->nullable();
            $table->string('recommend_doctor', 40)->nullable();
            $table->string('display_preference', 40)->default('named'); // named | anonymous
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('is_verified')->default(false);
            $table->string('status', 20)->default('pending'); // pending | published | rejected
            $table->timestamp('published_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('admin_note', 500)->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();

            $table->index(['status', 'category', 'published_at']);
            $table->index(['doctor_profile_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_reviews');
    }
};
