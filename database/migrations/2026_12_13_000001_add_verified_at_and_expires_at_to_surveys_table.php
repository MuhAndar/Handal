<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            if (!Schema::hasColumn('surveys', 'validator_id')) {
                $table->foreignId('validator_id')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
            $table->timestamp('verified_at')->nullable()->after('validator_id');
            $table->timestamp('expires_at')->nullable()->after('verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->dropColumn(['verified_at', 'expires_at']);
            if (Schema::hasColumn('surveys', 'validator_id')) {
                $table->dropConstrainedForeignId('validator_id');
            }
        });
    }
};
