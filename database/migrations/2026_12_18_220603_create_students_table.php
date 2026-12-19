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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->nullable()->unique();
            $table->string('last_name', 100);
            $table->string('first_names', 150);
            $table->string('sex', 20);
            $table->date('date_of_birth');
            $table->string('birth_place', 150);
            $table->string('nationality', 100);
            $table->string('phone', 40);
            $table->string('email')->nullable()->unique();
            $table->text('address');
            $table->string('academic_year', 20);
            $table->string('establishment');
            $table->string('program');
            $table->string('level', 80);
            $table->string('class_name', 100);
            $table->string('status', 30)->default('Actif');
            $table->string('guardian_name');
            $table->string('guardian_phone', 40);
            $table->string('guardian_profession');
            $table->text('guardian_address');
            $table->string('photo_path')->nullable();
            $table->json('administrative_documents')->nullable();
            $table->timestamps();

            $table->unique(['last_name', 'first_names', 'date_of_birth']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
