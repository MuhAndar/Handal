<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->string('revision_status')->default('none')->after('status');
            $table->text('revision_reason')->nullable()->after('revision_status');
            $table->timestamp('revision_requested_at')->nullable()->after('revision_reason');
        });
    }

    public function down(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->dropColumn(['revision_status', 'revision_reason', 'revision_requested_at']);
        });
    }
};
