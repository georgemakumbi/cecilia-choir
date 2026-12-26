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
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('is_active')->default(true)->after('password');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });

        Schema::create('membership_applications', function (Blueprint $table): void {
            $table->id();
            $table->string('application_number', 32)->unique();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('phone', 40);
            $table->string('gender', 40)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('residential_address')->nullable();
            $table->string('voice_section', 40);
            $table->text('previous_choir_experience')->nullable();
            $table->text('musical_skills')->nullable();
            $table->text('reason_for_joining');
            $table->timestamp('privacy_consented_at');
            $table->enum('status', ['pending', 'under_review', 'shortlisted', 'approved', 'rejected'])
                ->default('pending');
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('interview_assessments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('membership_application_id')->constrained()->restrictOnDelete();
            $table->foreignId('interviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('rescheduled_from_id')->nullable()
                ->constrained('interview_assessments')->restrictOnDelete();
            $table->timestamp('scheduled_at')->index();
            $table->string('venue')->nullable();
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'rescheduled'])->default('scheduled');
            $table->enum('outcome', ['pending', 'passed', 'failed', 'deferred'])->default('pending');
            $table->text('assessment_notes')->nullable();
            $table->text('recommendation')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['membership_application_id', 'created_at'], 'interviews_app_created_idx');
        });

        Schema::create('membership_application_decisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('membership_application_id')
                ->constrained(indexName: 'app_decisions_application_fk')->restrictOnDelete();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('decision', ['approved', 'rejected']);
            $table->text('reason')->nullable();
            $table->timestamp('decided_at');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['membership_application_id', 'decided_at'], 'app_decisions_app_decided_idx');
        });

        Schema::create('members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('membership_application_id')->unique()->constrained()->restrictOnDelete();
            $table->string('member_number', 32)->unique();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('phone', 40);
            $table->string('gender', 40)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('residential_address')->nullable();
            $table->string('voice_section', 40);
            $table->date('joined_at');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'voice_section']);
        });

        Schema::create('albums', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('artwork_path')->nullable();
            $table->unsignedSmallInteger('release_year')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('songs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('album_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('audio_path')->nullable();
            $table->unsignedSmallInteger('track_number')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['album_id', 'slug']);
            $table->index(['album_id', 'track_number']);
        });

        Schema::create('videos', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('source', ['youtube', 'upload'])->default('youtube');
            $table->string('youtube_video_id', 20)->nullable();
            $table->string('video_path')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('venue');
            $table->text('address')->nullable();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->nullable();
            $table->string('poster_path')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['published_at', 'starts_at']);
        });

        Schema::create('announcements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 80)->nullable();
            $table->longText('body');
            $table->string('image_path')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('galleries', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('gallery_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('gallery_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->string('alt_text')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['gallery_id', 'sort_order']);
        });

        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('phone', 40)->nullable();
            $table->string('subject');
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 120)->index();
            $table->text('description')->nullable();
            $table->nullableMorphs('auditable');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->json('context')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('events');
        Schema::dropIfExists('videos');
        Schema::dropIfExists('songs');
        Schema::dropIfExists('albums');
        Schema::dropIfExists('members');
        Schema::dropIfExists('membership_application_decisions');
        Schema::dropIfExists('interview_assessments');
        Schema::dropIfExists('membership_applications');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['is_active', 'last_login_at']);
        });
    }
};
