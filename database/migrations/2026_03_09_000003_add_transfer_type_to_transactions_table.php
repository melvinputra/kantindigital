<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add transfer types to enum
        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM('topup', 'payment', 'refund', 'transfer_out', 'transfer_in') NOT NULL");

        // Add related_user_id for tracking transfer recipient/sender
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('related_user_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['related_user_id']);
            $table->dropColumn('related_user_id');
        });

        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM('topup', 'payment') NOT NULL");
    }
};
