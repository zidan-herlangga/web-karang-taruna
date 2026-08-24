<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->boolean('with_closing')->default(true)->after('body');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->string('letter_font', 20)->default('times')->after('margin_left');
        });
    }

    public function down(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->dropColumn('with_closing');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('letter_font');
        });
    }
};
