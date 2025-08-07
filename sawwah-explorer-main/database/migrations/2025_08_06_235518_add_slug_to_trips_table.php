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
               $table->string('slug')->nullable()->after('id');
        });

        // ② املأ slug لكل سجل موجود
        DB::table('trips')->orderBy('id')->lazyById()->each(function ($row) {
            $base = Str::slug($row->title ?: 'trip-'.$row->id);
            $slug = $base;
            $i = 1;
            while (
                DB::table('trips')
                  ->where('slug', $slug)
                  ->where('id', '!=', $row->id)
                  ->exists()
            ) {
                $slug = $base.'-'.$i++;
            }
            DB::table('trips')->where('id', $row->id)->update(['slug' => $slug]);
        });

        // ③ اجعل العمود NOT NULL + فهرس فريد
        Schema::table('trips', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
            $table->unique('slug');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
             $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
