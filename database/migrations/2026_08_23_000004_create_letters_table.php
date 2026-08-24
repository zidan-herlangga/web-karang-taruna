<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->string('number')->nullable();
            $table->unsignedInteger('sequence')->nullable();
            $table->unsignedInteger('number_year')->nullable();
            $table->string('subject');
            $table->string('recipient_name');
            $table->string('recipient_detail', 300)->nullable();
            $table->string('place', 60)->nullable();
            $table->date('letter_date');
            $table->longText('body');
            $table->json('signers')->nullable();
            $table->string('cc', 300)->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
