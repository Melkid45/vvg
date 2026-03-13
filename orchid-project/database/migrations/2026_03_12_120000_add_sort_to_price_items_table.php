<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('price_items', function (Blueprint $table) {
            $table->unsignedInteger('sort')->default(0)->after('title');
        });

        $items = DB::table('price_items')
            ->orderBy('id')
            ->pluck('id');

        foreach ($items as $index => $id) {
            DB::table('price_items')
                ->where('id', $id)
                ->update(['sort' => $index + 1]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('price_items', function (Blueprint $table) {
            $table->dropColumn('sort');
        });
    }
};
