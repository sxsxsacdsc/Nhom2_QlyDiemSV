<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feedbacks', function (Blueprint $table) {
            $table->timestamp('viewed_at')->nullable();
        });

        // Phản hồi đã được xử lý trước đó thì coi như đã xem
        DB::table('feedbacks')->where('status', '!=', 'pending')->update(['viewed_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('feedbacks', function (Blueprint $table) {
            $table->dropColumn('viewed_at');
        });
    }
};
