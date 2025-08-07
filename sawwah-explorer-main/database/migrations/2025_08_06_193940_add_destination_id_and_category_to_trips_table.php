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
        Schema::table('trips', function (Blueprint $table) {
               $table->foreignId('destination_id')->nullable()->constrained('destinations')->onDelete('set null');
            $table->string('category')->nullable(); // family, solo, kids
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
               $table->dropForeign(['destination_id']);
            $table->dropColumn(['destination_id', 'category']);
        });
    }
};
