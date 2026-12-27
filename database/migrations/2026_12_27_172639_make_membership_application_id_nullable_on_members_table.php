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
        Schema::table('members', function (Blueprint $table): void {
            $table->dropForeign(['membership_application_id']);
        });

        Schema::table('members', function (Blueprint $table): void {
            $table->unsignedBigInteger('membership_application_id')->nullable()->change();
            $table->foreign('membership_application_id')
                ->references('id')
                ->on('membership_applications')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table): void {
            $table->dropForeign(['membership_application_id']);
        });

        Schema::table('members', function (Blueprint $table): void {
            $table->unsignedBigInteger('membership_application_id')->nullable(false)->change();
            $table->foreign('membership_application_id')
                ->references('id')
                ->on('membership_applications')
                ->restrictOnDelete();
        });
    }
};
