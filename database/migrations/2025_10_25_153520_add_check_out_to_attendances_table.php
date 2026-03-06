<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // ✅ Add check_in if missing
            if (!Schema::hasColumn('attendances', 'check_in')) {
                $table->timestamp('check_in')->nullable();
            }

            // ✅ Add check_out if missing
            if (!Schema::hasColumn('attendances', 'check_out')) {
                $table->timestamp('check_out')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'check_in')) {
                $table->dropColumn('check_in');
            }
            if (Schema::hasColumn('attendances', 'check_out')) {
                $table->dropColumn('check_out');
            }
        });
    }
};
