<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->decimal('margin_top', 4, 1)->default(2)->after('paper_size');
            $table->decimal('margin_right', 4, 1)->default(2)->after('margin_top');
            $table->decimal('margin_bottom', 4, 1)->default(2.2)->after('margin_right');
            $table->decimal('margin_left', 4, 1)->default(2.5)->after('margin_bottom');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['margin_top', 'margin_right', 'margin_bottom', 'margin_left']);
        });
    }
};
