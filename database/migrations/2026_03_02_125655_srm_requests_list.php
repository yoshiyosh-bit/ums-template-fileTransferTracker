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
    public function up(): void
    {
        Schema::create('srm_requests_list', function (Blueprint $table) {
            $table->bigIncrements('request_ID');
            $table->string('file_Origin')->nullable();
            $table->string('file_Destination')->nullable();
            $table->integer('file_Count')->nullable();
            $table->string('file_Description')->nullable();
            $table->boolean('file_Status')->default(0)->comment('0 = pending, 1 = approved');
            $table->string('requested_By')->nullable();
            $table->timestamp('requested_At')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('srm_requests_list');
    }
};
