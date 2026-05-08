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
    Schema::table('users', function (Blueprint $table) {
        // Hapa tunaongeza column ya status baada ya column ya address
       if (!Schema::hasColumn('users', 'status')) {
            $table->string('status')->default('active')->after('address');
        }
    });
}

/**
 * Reverse the migrations.
 */
public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        // Hapa tunasema ikitokea tunafanya rollback, ifute hiyo column
        $table->dropColumn('status');
    });
}
};
