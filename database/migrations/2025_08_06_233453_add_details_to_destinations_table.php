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
        Schema::table('destinations', function (Blueprint $table) {
              $table->string('slug')->nullable()->after('id');
            $table->text('intro_ar')->nullable()->after('name_en');
            $table->text('intro_en')->nullable()->after('intro_ar');
            $table->string('hero_image')->nullable()->after('intro_en');
            $table->decimal('lat', 10, 7)->nullable()->after('hero_image');
            $table->decimal('lng', 10, 7)->nullable()->after('lat');
        });



        /* ② املأ slug لكل سجل قديم */
        DB::table('destinations')
            ->select('id', 'name_en', 'name_ar')
            ->orderBy('id')
            ->lazyById()
            ->each(function ($row) {
                // توليد slug من name_en أو name_ar
                $base = Str::slug($row->name_en ?: $row->name_ar ?: 'destination-'.$row->id);
                $slug = $base;
                $i = 1;

                // حرِّص على فرادة الـ slug
                while (
                    DB::table('destinations')
                        ->where('slug', $slug)
                        ->where('id', '!=', $row->id)
                        ->exists()
                ) {
                    $slug = $base.'-'.$i++;
                }

                DB::table('destinations')
                    ->where('id', $row->id)
                    ->update(['slug' => $slug]);
            });

        /* ③ اجعل slug NOT NULL ثم أضف الفهرس الفريد */
        Schema::table('destinations', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            
                $table->dropColumn(['slug','intro_ar','intro_en','hero_image','lat','lng']);
                  $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
