<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Resolution shows how it was closed: 'Claimed' (for Lost) or 'Returned' (for Found)
            $table->enum('resolution', ['Claimed', 'Returned'])->nullable()->after('status');
            $table->timestamp('closed_at')->nullable()->after('resolution');

            // helpful indexes
            $table->index('resolution');
            $table->index('closed_at');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex(['resolution']);
            $table->dropIndex(['closed_at']);
            $table->dropColumn(['resolution', 'closed_at']);
        });
    }
};
