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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->enum('name',['Основы алгоритмизации и программирования', 'Основы веб-дизайна','Основы проектирования баз данных']);
            $table->timestamp('date_start_at');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('payment',['наличными','переводом по номеру телефона']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
