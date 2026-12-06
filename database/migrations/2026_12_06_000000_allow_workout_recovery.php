<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workout_sessions', fn (Blueprint $table) => $table->timestampTz('recovery_started_at')->nullable());
        $this->resolutionConstraint('');
    }

    public function down(): void
    {
        $this->resolutionConstraint(' AND origin_session_id <> resolved_session_id');
        Schema::table('workout_sessions', fn (Blueprint $table) => $table->dropColumn('recovery_started_at'));
    }

    private function resolutionConstraint(string $restriction): void
    {
        DB::statement('ALTER TABLE penalties DROP CONSTRAINT penalties_check');
        DB::statement("ALTER TABLE penalties ADD CONSTRAINT penalties_check CHECK (
            (status = 'pending' AND resolved_at IS NULL AND resolved_session_id IS NULL)
            OR (status = 'resolved' AND resolved_at IS NOT NULL AND resolved_session_id IS NOT NULL $restriction)
        )");
    }
};
