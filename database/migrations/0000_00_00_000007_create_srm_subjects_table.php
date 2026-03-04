<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('srm_subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->decimal('units', 5, 2)->nullable(); // e.g., 3.00 units
            $table->integer('clock_hours')->nullable();
            $table->boolean('is_lab')->default(0);
            $table->string('lab_type')->nullable();
            $table->boolean('is_seminar')->default(0);
            $table->boolean('has_conflicts')->default(0);
            $table->boolean('has_energy')->default(0);
            $table->boolean('is_evaluated')->default(0);
            $table->boolean('is_graded')->default(1);
            $table->boolean('is_major')->default(0);
            
            // Foreign keys
            $table->unsignedBigInteger('academicgroup_id')->nullable();
            $table->unsignedBigInteger('program_id')->nullable();

            $table->boolean('is_active')->default(1);
            
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            
            $table->timestamps();

            // Optional: add foreign key constraints
            $table->foreign('academicgroup_id')->references('id')->on('sys_academicgroups')->onDelete('set null');
            $table->foreign('program_id')->references('id')->on('srm_programs')->onDelete('set null');
            $table->foreign('created_by')->references('user_id')->on('srm_users')->onDelete('set null');
            $table->foreign('updated_by')->references('user_id')->on('srm_users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('srm_subjects');
    }
};
