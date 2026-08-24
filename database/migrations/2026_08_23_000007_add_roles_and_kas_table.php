<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('super_admin')->after('password');
        });

        Schema::create('kas_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type'); // masuk | keluar
            $table->decimal('amount', 14, 2);
            $table->string('description');
            $table->string('reference')->nullable(); // no. kwitansi / sumber dana
            $table->date('transaction_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_transactions');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
