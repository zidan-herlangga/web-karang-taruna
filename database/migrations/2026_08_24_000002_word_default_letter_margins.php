<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->decimal('margin_top', 4, 2)->default(2.54)->change();
            $table->decimal('margin_right', 4, 2)->default(2.54)->change();
            $table->decimal('margin_bottom', 4, 2)->default(2.54)->change();
            $table->decimal('margin_left', 4, 2)->default(2.54)->change();
        });

        // Selaraskan baris yang masih memakai default lama.
        DB::table('settings')
            ->where('margin_top', 2)
            ->where('margin_right', 2)
            ->where('margin_bottom', 2.2)
            ->where('margin_left', 2.5)
            ->update([
                'margin_top' => 2.54,
                'margin_right' => 2.54,
                'margin_bottom' => 2.54,
                'margin_left' => 2.54,
            ]);
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->decimal('margin_top', 4, 1)->default(2)->change();
            $table->decimal('margin_right', 4, 1)->default(2)->change();
            $table->decimal('margin_bottom', 4, 1)->default(2.2)->change();
            $table->decimal('margin_left', 4, 1)->default(2.5)->change();
        });
    }
};
